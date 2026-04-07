<?php

return [

    'access_token' => env('MERCADOPAGO_ACCESS_TOKEN', ''),

    'public_key' => env('MERCADOPAGO_PUBLIC_KEY', ''),

    'webhook_secret' => env('MERCADOPAGO_WEBHOOK_SECRET', ''),

    'statement_descriptor' => env('MERCADOPAGO_STATEMENT_DESCRIPTOR', 'Legal Flow'),

];
