<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

class MercadoPagoService
{
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(config('mercadopago.access_token'));
    }

    public function createPreference(Payment $payment): array
    {
        $client = new PreferenceClient();

        $appUrl = rtrim(config('app.url'), '/');

        $preference = $client->create([
            'items' => [
                [
                    'title' => $payment->description ?: 'Servicio Legal Flow',
                    'quantity' => 1,
                    'unit_price' => (float) $payment->amount,
                    'currency_id' => $payment->currency,
                ],
            ],
            'back_urls' => [
                'success' => $appUrl . '/pago/resultado?ref=' . $payment->external_reference,
                'failure' => $appUrl . '/pago/resultado?ref=' . $payment->external_reference,
                'pending' => $appUrl . '/pago/resultado?ref=' . $payment->external_reference,
            ],
            'auto_return' => 'approved',
            'notification_url' => $appUrl . '/api/webhooks/mercadopago',
            'external_reference' => $payment->external_reference,
            'statement_descriptor' => config('mercadopago.statement_descriptor', 'Legal Flow'),
            'expires' => false,
        ]);

        $payment->update([
            'mp_preference_id' => $preference->id,
        ]);

        return [
            'preference_id' => $preference->id,
            'init_point' => $preference->init_point,
            'sandbox_init_point' => $preference->sandbox_init_point,
        ];
    }

    public function getPaymentInfo(string $mpPaymentId): ?array
    {
        try {
            $client = new PaymentClient();
            $mpPayment = $client->get((int) $mpPaymentId);

            if (! $mpPayment) {
                return null;
            }

            return [
                'id' => $mpPayment->id,
                'status' => $mpPayment->status,
                'status_detail' => $mpPayment->status_detail,
                'external_reference' => $mpPayment->external_reference,
                'transaction_amount' => $mpPayment->transaction_amount,
                'currency_id' => $mpPayment->currency_id,
                'payment_method_id' => $mpPayment->payment_method_id,
                'payment_type_id' => $mpPayment->payment_type_id,
                'date_approved' => $mpPayment->date_approved,
                'date_created' => $mpPayment->date_created,
                'payer' => [
                    'email' => $mpPayment->payer?->email ?? null,
                ],
            ];
        } catch (\Throwable $e) {
            Log::error('MercadoPago: error fetching payment info', [
                'mp_payment_id' => $mpPaymentId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function validateWebhookSignature(Request $request): bool
    {
        $secret = config('mercadopago.webhook_secret');

        if (empty($secret)) {
            if (app()->environment('production')) {
                Log::error('MercadoPago: webhook secret not configured in production — rejecting request');

                return false;
            }

            Log::warning('MercadoPago: webhook secret not configured, skipping signature validation (non-production)');

            return true;
        }

        $xSignature = $request->header('x-signature', '');
        $xRequestId = $request->header('x-request-id', '');
        $dataId = $request->query('data.id', $request->input('data.id', ''));

        if (empty($xSignature)) {
            return false;
        }

        $parts = explode(',', $xSignature);
        $ts = null;
        $hash = null;

        foreach ($parts as $part) {
            $keyValue = explode('=', $part, 2);
            if (count($keyValue) === 2) {
                $key = trim($keyValue[0]);
                $value = trim($keyValue[1]);
                if ($key === 'ts') {
                    $ts = $value;
                } elseif ($key === 'v1') {
                    $hash = $value;
                }
            }
        }

        if (! $ts || ! $hash) {
            return false;
        }

        $manifest = "id:{$dataId};request-id:{$xRequestId};ts:{$ts};";
        $computedHash = hash_hmac('sha256', $manifest, $secret);

        return hash_equals($computedHash, $hash);
    }

    public function isConfigured(): bool
    {
        return ! empty(config('mercadopago.access_token'));
    }
}
