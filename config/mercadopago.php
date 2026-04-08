<?php

return [

    'access_token' => env('MERCADOPAGO_ACCESS_TOKEN', ''),

    'public_key' => env('MERCADOPAGO_PUBLIC_KEY', ''),

    'webhook_secret' => env('MERCADOPAGO_WEBHOOK_SECRET', ''),

    'statement_descriptor' => env('MERCADOPAGO_STATEMENT_DESCRIPTOR', 'Legal Flow'),

    /*
     * Checkout Pro: las tarjetas de prueba solo funcionan en sandbox.mercadopago.com.
     * null = automático: sandbox si APP_ENV !== production; true/fuerza sandbox; false/fuerza producción.
     */
    'sandbox_checkout' => env('MERCADOPAGO_SANDBOX_CHECKOUT'),

    /*
     * URL base pública con HTTPS para back_urls y notification_url (Checkout Pro).
     * Vacío = se usa APP_URL. Mercado Pago indica que localhost/http no son fiables en sandbox.
     * Ejemplo: https://tu-subdominio.ngrok-free.app
     */
    'public_url' => env('MERCADOPAGO_PUBLIC_URL', ''),

];
