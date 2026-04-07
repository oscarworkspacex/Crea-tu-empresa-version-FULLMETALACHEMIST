<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class MercadoPagoWebhookController extends Controller
{
    public function handle(Request $request, MercadoPagoService $mpService): Response
    {
        if (! $mpService->validateWebhookSignature($request)) {
            Log::warning('MercadoPago webhook: invalid signature', [
                'ip' => $request->ip(),
                'x_signature' => $request->header('x-signature', ''),
                'x_request_id' => $request->header('x-request-id', ''),
                'user_agent' => $request->userAgent(),
            ]);

            return response('', 401);
        }

        $type = $request->input('type');
        $action = $request->input('action');

        if ($type !== 'payment') {
            return response('', 200);
        }

        $mpPaymentId = $request->input('data.id');

        if (! $mpPaymentId) {
            Log::warning('MercadoPago webhook: missing data.id', [
                'body' => $request->all(),
            ]);

            return response('', 200);
        }

        Log::info('MercadoPago webhook: processing payment', [
            'mp_payment_id' => $mpPaymentId,
            'action' => $action,
        ]);

        $mpPaymentInfo = $mpService->getPaymentInfo((string) $mpPaymentId);

        if (! $mpPaymentInfo) {
            Log::error('MercadoPago webhook: could not fetch payment info', [
                'mp_payment_id' => $mpPaymentId,
            ]);

            return response('', 200);
        }

        $externalReference = $mpPaymentInfo['external_reference'] ?? null;

        if (! $externalReference) {
            Log::warning('MercadoPago webhook: payment has no external_reference', [
                'mp_payment_id' => $mpPaymentId,
            ]);

            return response('', 200);
        }

        $payment = Payment::where('external_reference', $externalReference)->first();

        if (! $payment) {
            Log::warning('MercadoPago webhook: no matching Payment record', [
                'external_reference' => $externalReference,
                'mp_payment_id' => $mpPaymentId,
            ]);

            return response('', 200);
        }

        if ($payment->status === 'approved') {
            return response('', 200);
        }

        $mpStatus = $mpPaymentInfo['status'] ?? 'unknown';

        match ($mpStatus) {
            'approved' => $payment->markAsApproved((string) $mpPaymentId, $mpPaymentInfo),
            'rejected', 'cancelled', 'refunded', 'charged_back' => $payment->markAsRejected((string) $mpPaymentId, $mpPaymentInfo),
            default => $payment->markAsPending((string) $mpPaymentId, $mpPaymentInfo),
        };

        Log::info('MercadoPago webhook: payment updated', [
            'payment_id' => $payment->id,
            'external_reference' => $externalReference,
            'status' => $mpStatus,
        ]);

        return response('', 200);
    }
}
