<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use JsonException;
use Throwable;

/**
 * Compact, URL-safe OAuth "state" carrying login vs register intent.
 * Signed with the app key (HMAC) so it cannot be forged without shorter URLs than Crypt payloads.
 */
final class GoogleOAuthStateCodec
{
    public function encodeAuthMode(string $mode): string
    {
        $mode = in_array($mode, ['login', 'register'], true) ? $mode : 'login';

        try {
            $payload = json_encode([
                'm' => $mode,
                'exp' => now()->addMinutes(15)->getTimestamp(),
            ], JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $payload = json_encode([
                'm' => 'login',
                'exp' => now()->addMinutes(15)->getTimestamp(),
            ]) ?: '{"m":"login","exp":0}';
        }

        $key = $this->signingKey();
        $signature = hash_hmac('sha256', $payload, $key, true);

        return $this->base64UrlEncode($payload).'.'.$this->base64UrlEncode($signature);
    }

    public function decodeAuthMode(?string $state): string
    {
        if ($state === null || $state === '') {
            return 'login';
        }

        $parts = explode('.', $state, 2);
        if (count($parts) !== 2) {
            return 'login';
        }

        [$payloadEncoded, $signatureEncoded] = $parts;
        $payload = $this->base64UrlDecode($payloadEncoded);
        $signature = $this->base64UrlDecode($signatureEncoded);

        if ($payload === false || $signature === false || $payload === '' || $signature === '') {
            return 'login';
        }

        $key = $this->signingKey();
        $expected = hash_hmac('sha256', $payload, $key, true);

        if (! hash_equals($expected, $signature)) {
            return 'login';
        }

        try {
            $decoded = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return 'login';
        }

        if (! is_array($decoded)) {
            return 'login';
        }

        if (($decoded['exp'] ?? 0) < now()->getTimestamp()) {
            return 'login';
        }

        $mode = $decoded['m'] ?? 'login';

        return in_array($mode, ['login', 'register'], true) ? $mode : 'login';
    }

    private function signingKey(): string
    {
        $key = (string) Config::get('app.key', '');

        if (str_starts_with($key, 'base64:')) {
            return (string) base64_decode(substr($key, 7), true);
        }

        return $key;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string|false
    {
        $value = strtr($value, '-_', '+/');
        $pad = strlen($value) % 4;
        if ($pad !== 0) {
            $value .= str_repeat('=', 4 - $pad);
        }

        return base64_decode($value, true);
    }
}
