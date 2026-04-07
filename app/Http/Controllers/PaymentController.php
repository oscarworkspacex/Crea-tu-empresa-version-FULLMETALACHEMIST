<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\IntakeSubmission;
use App\Models\Payment;
use App\Services\MercadoPagoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function status(): JsonResponse
    {
        return response()->json([
            'payments_enabled' => AppSetting::paymentsEnabled(),
        ]);
    }

    public function show(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (! $user || $submission->user_id !== $user->id) {
            abort(403, 'No tienes acceso a esta información.');
        }

        if ($submission->payment_status === 'paid') {
            return response()->json([
                'already_paid' => true,
                'message' => 'Este formulario ya fue pagado.',
            ]);
        }

        $formData = $submission->form_data ?? [];
        $latestPayment = $submission->latestPayment;

        return response()->json([
            'already_paid' => false,
            'submission' => [
                'id' => $submission->id,
                'company_names' => $submission->getCompanyNames(),
                'society_type' => $formData['tipoSociedad'] ?? null,
                'capital_total' => $formData['capitalTotal'] ?? 0,
                'socios_count' => count($formData['socios'] ?? []),
                'submitted_at' => $submission->submitted_at?->format('d/m/Y H:i'),
            ],
            'payment' => [
                'amount' => AppSetting::paymentAmount(),
                'currency' => AppSetting::paymentCurrency(),
                'description' => AppSetting::paymentDescription(),
            ],
            'payment_record' => $latestPayment ? [
                'status' => $latestPayment->status,
                'external_reference' => $latestPayment->external_reference,
                'mp_preference_id' => $latestPayment->mp_preference_id,
            ] : null,
        ]);
    }

    public function createPreference(
        Request $request,
        IntakeSubmission $submission,
        MercadoPagoService $mpService,
    ): JsonResponse {
        $user = $request->user();

        if (! $user || $submission->user_id !== $user->id) {
            abort(403, 'No tienes acceso a esta solicitud.');
        }

        if ($submission->payment_status === 'paid') {
            return response()->json([
                'error' => 'Esta solicitud ya fue pagada.',
            ], 409);
        }

        if (! $mpService->isConfigured()) {
            return response()->json([
                'error' => 'El sistema de pagos no está configurado. Contacta al administrador.',
            ], 503);
        }

        try {
            $payment = DB::transaction(function () use ($submission, $user) {
                Payment::where('payable_type', IntakeSubmission::class)
                    ->where('payable_id', $submission->id)
                    ->where('status', 'pending')
                    ->whereNull('mp_payment_id')
                    ->update(['status' => 'cancelled']);

                return Payment::create([
                    'payable_type' => IntakeSubmission::class,
                    'payable_id' => $submission->id,
                    'user_id' => $user->id,
                    'amount' => AppSetting::paymentAmount(),
                    'currency' => AppSetting::paymentCurrency(),
                    'status' => 'pending',
                    'description' => AppSetting::paymentDescription(),
                    'external_reference' => Payment::generateExternalReference(),
                ]);
            });

            $result = $mpService->createPreference($payment);

            return response()->json($result);
        } catch (\MercadoPago\Exceptions\MPApiException $e) {
            $apiResponse = $e->getApiResponse();
            $content = json_decode($apiResponse->getContent(), true);

            Log::error('MercadoPago: API error creating preference', [
                'submission_id' => $submission->id,
                'user_id' => $user->id,
                'status_code' => $e->getStatusCode(),
                'api_message' => $content['message'] ?? $e->getMessage(),
                'api_error' => $content['error'] ?? null,
                'api_cause' => $content['cause'] ?? null,
            ]);

            return response()->json([
                'error' => 'No se pudo crear la sesión de pago. Inténtalo de nuevo.',
            ], 500);
        } catch (\Throwable $e) {
            Log::error('MercadoPago: error creating preference', [
                'submission_id' => $submission->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'No se pudo crear la sesión de pago. Inténtalo de nuevo.',
            ], 500);
        }
    }

    public function showByReference(Request $request, string $reference): JsonResponse
    {
        $user = $request->user();
        $payment = Payment::where('external_reference', $reference)->first();

        if (! $payment || $payment->user_id !== $user->id) {
            abort(404, 'Pago no encontrado.');
        }

        $payable = $payment->payable;
        $formData = $payable instanceof IntakeSubmission ? ($payable->form_data ?? []) : [];

        return response()->json([
            'payment' => [
                'status' => $payment->status,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => $payment->description,
                'external_reference' => $payment->external_reference,
                'paid_at' => $payment->paid_at?->format('d/m/Y H:i'),
                'mp_status' => $payment->mp_status,
                'mp_status_detail' => $payment->mp_status_detail,
            ],
            'submission' => $payable instanceof IntakeSubmission ? [
                'id' => $payable->id,
                'company_names' => $payable->getCompanyNames(),
                'society_type' => $formData['tipoSociedad'] ?? null,
            ] : null,
        ]);
    }

    /**
     * Sync payment status directly with Mercado Pago API.
     * Used as fallback when webhooks can't reach the server (local dev, network issues).
     */
    public function syncByReference(
        Request $request,
        string $reference,
        MercadoPagoService $mpService,
    ): JsonResponse {
        $user = $request->user();
        $payment = Payment::where('external_reference', $reference)->first();

        if (! $payment || $payment->user_id !== $user->id) {
            abort(404, 'Pago no encontrado.');
        }

        if ($payment->status === 'approved') {
            return $this->buildPaymentResponse($payment);
        }

        $mpPaymentId = $request->query('payment_id');

        if (! $mpPaymentId || ! $mpService->isConfigured()) {
            return $this->buildPaymentResponse($payment);
        }

        $mpInfo = $mpService->getPaymentInfo((string) $mpPaymentId);

        if (! $mpInfo) {
            return $this->buildPaymentResponse($payment);
        }

        if (($mpInfo['external_reference'] ?? '') !== $payment->external_reference) {
            Log::warning('Payment sync: external_reference mismatch', [
                'expected' => $payment->external_reference,
                'received' => $mpInfo['external_reference'] ?? null,
            ]);

            return $this->buildPaymentResponse($payment);
        }

        $mpStatus = $mpInfo['status'] ?? 'unknown';

        match ($mpStatus) {
            'approved' => $payment->markAsApproved((string) $mpPaymentId, $mpInfo),
            'rejected', 'cancelled', 'refunded', 'charged_back' => $payment->markAsRejected((string) $mpPaymentId, $mpInfo),
            default => $payment->markAsPending((string) $mpPaymentId, $mpInfo),
        };

        $payment->refresh();

        Log::info('Payment sync: status updated via direct check', [
            'payment_id' => $payment->id,
            'mp_payment_id' => $mpPaymentId,
            'status' => $mpStatus,
        ]);

        return $this->buildPaymentResponse($payment);
    }

    private function buildPaymentResponse(Payment $payment): JsonResponse
    {
        $payable = $payment->payable;
        $formData = $payable instanceof IntakeSubmission ? ($payable->form_data ?? []) : [];

        return response()->json([
            'payment' => [
                'status' => $payment->status,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => $payment->description,
                'external_reference' => $payment->external_reference,
                'paid_at' => $payment->paid_at?->format('d/m/Y H:i'),
                'mp_status' => $payment->mp_status,
                'mp_status_detail' => $payment->mp_status_detail,
            ],
            'submission' => $payable instanceof IntakeSubmission ? [
                'id' => $payable->id,
                'company_names' => $payable->getCompanyNames(),
                'society_type' => $formData['tipoSociedad'] ?? null,
            ] : null,
        ]);
    }
}
