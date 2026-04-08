<?php

namespace Tests\Unit;

use App\Services\MercadoPagoService;
use Tests\TestCase;

class MercadoPagoServiceCallbackUrlTest extends TestCase
{
    public function test_application_base_url_uses_public_url_when_set(): void
    {
        config([
            'mercadopago.public_url' => 'https://abc.ngrok-free.app/',
            'app.url' => 'http://127.0.0.1:8000',
        ]);

        $service = new MercadoPagoService;

        $this->assertSame('https://abc.ngrok-free.app', $service->applicationBaseUrlForCallbacks());
    }

    public function test_application_base_url_falls_back_to_app_url(): void
    {
        config([
            'mercadopago.public_url' => '',
            'app.url' => 'http://127.0.0.1:8000',
        ]);

        $service = new MercadoPagoService;

        $this->assertSame('http://127.0.0.1:8000', $service->applicationBaseUrlForCallbacks());
    }

    public function test_callbacks_are_public_https_false_for_localhost(): void
    {
        config([
            'mercadopago.public_url' => '',
            'app.url' => 'http://127.0.0.1:8000',
        ]);

        $service = new MercadoPagoService;

        $this->assertFalse($service->callbacksArePublicHttps());
    }

    public function test_callbacks_are_public_https_true_for_ngrok(): void
    {
        config([
            'mercadopago.public_url' => 'https://test.ngrok-free.app',
            'app.url' => 'http://127.0.0.1:8000',
        ]);

        $service = new MercadoPagoService;

        $this->assertTrue($service->callbacksArePublicHttps());
    }
}
