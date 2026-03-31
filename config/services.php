<?php

$resolveOutboundSslVerify = static function (): bool|string {
    $cacert = env('HTTP_CLIENT_CACERT_PATH') ?: env('GOOGLE_CACERT_PATH');
    if (is_string($cacert) && $cacert !== '' && is_file($cacert)) {
        return $cacert;
    }

    $explicit = env('HTTP_CLIENT_VERIFY') ?: env('GOOGLE_HTTP_VERIFY');
    if ($explicit !== null && $explicit !== '') {
        return filter_var($explicit, FILTER_VALIDATE_BOOLEAN);
    }

    return env('APP_ENV') === 'production';
};

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have a
    | consistent place to locate this type of information.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
     * SSL para salidas HTTPS (Guzzle / Illuminate Http) en Windows sin CA bundle.
     * HTTP_CLIENT_* tiene prioridad; si no existen, se usan GOOGLE_* por compatibilidad.
     */
    'outbound_ssl' => [
        'verify' => $resolveOutboundSslVerify(),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        // Fallback for Socialite bootstrap; the app overrides this with the current request host in GoogleAuthController.
        'redirect' => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
        'guzzle' => [
            'verify' => $resolveOutboundSslVerify(),
        ],
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],

];
