<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\IntakeSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
                'link' => AppSetting::paymentLink(),
            ],
        ]);
    }
}
