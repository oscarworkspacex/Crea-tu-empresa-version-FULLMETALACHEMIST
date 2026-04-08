<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Services\MercadoPagoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403);
        }

        return response()->json([
            'payments_enabled' => AppSetting::paymentsEnabled(),
            'payment_amount' => AppSetting::paymentAmount(),
            'payment_description' => AppSetting::paymentDescription(),
            'payment_currency' => AppSetting::paymentCurrency(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'payments_enabled' => ['sometimes', 'boolean'],
            'payment_amount' => ['sometimes', 'numeric', 'min:0'],
            'payment_description' => ['sometimes', 'string', 'max:255'],
            'payment_currency' => ['sometimes', 'string', 'in:MXN,USD'],
        ]);

        foreach ($validated as $key => $value) {
            $storedValue = is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? '');
            AppSetting::setValue($key, $storedValue);
        }

        return response()->json([
            'success' => true,
            'message' => 'Configuración de pagos actualizada.',
        ]);
    }

    public function connectionStatus(Request $request, MercadoPagoService $mpService): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403);
        }

        $callbackBase = $mpService->applicationBaseUrlForCallbacks();
        $webhookUrl = $callbackBase . '/api/webhooks/mercadopago';

        return response()->json([
            'connected' => $mpService->isConfigured(),
            'webhook_url' => $webhookUrl,
            'callback_base_url' => $callbackBase,
            'callbacks_public_https' => $mpService->callbacksArePublicHttps(),
            'mode' => app()->environment('production') ? 'production' : 'sandbox',
            'checkout_redirect' => $mpService->shouldUseSandboxCheckout() ? 'sandbox' : 'production',
        ]);
    }
}
