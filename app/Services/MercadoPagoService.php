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

        $isPublic = $this->isPublicUrl($appUrl);
        $resultUrl = $appUrl . '/pago/resultado?ref=' . $payment->external_reference;

        $preferenceData = [
            'items' => [
                [
                    'title' => $payment->description ?: 'Servicio Legal Flow',
                    'quantity' => 1,
                    'unit_price' => (float) $payment->amount,
                    'currency_id' => $payment->currency,
                ],
            ],
            'external_reference' => $payment->external_reference,
            'statement_descriptor' => config('mercadopago.statement_descriptor', 'Legal Flow'),
        ];

        $preferenceData['back_urls'] = [
            'success' => $resultUrl,
            'failure' => $resultUrl,
            'pending' => $resultUrl,
        ];

        if ($isPublic) {
            $preferenceData['auto_return'] = 'approved';
            $preferenceData['notification_url'] = $appUrl . '/api/webhooks/mercadopago';
        }

        $preference = $client->create($preferenceData);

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

    private function isPublicUrl(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);

        if (! $host) {
            return false;
        }

        $privatePatterns = ['localhost', '127.0.0.1', '0.0.0.0', '::1', '10.', '192.168.', '172.'];

        foreach ($privatePatterns as $pattern) {
            if (str_starts_with($host, $pattern)) {
                return false;
            }
        }

        return true;
    }
}
