<?php

namespace Tests\Unit;

use App\Services\MercadoPagoService;
use Tests\TestCase;

class MercadoPagoServiceSandboxTest extends TestCase
{
    public function test_should_use_sandbox_checkout_when_env_not_production_and_setting_unset(): void
    {
        config(['mercadopago.sandbox_checkout' => null]);
        app()->detectEnvironment(fn () => 'local');

        $service = new MercadoPagoService;

        $this->assertTrue($service->shouldUseSandboxCheckout());
    }

    public function test_should_not_use_sandbox_checkout_in_production_when_setting_unset(): void
    {
        config(['mercadopago.sandbox_checkout' => null]);
        app()->detectEnvironment(fn () => 'production');

        $service = new MercadoPagoService;

        $this->assertFalse($service->shouldUseSandboxCheckout());
    }

    public function test_sandbox_checkout_true_forces_sandbox_even_in_production(): void
    {
        config(['mercadopago.sandbox_checkout' => 'true']);
        app()->detectEnvironment(fn () => 'production');

        $service = new MercadoPagoService;

        $this->assertTrue($service->shouldUseSandboxCheckout());
    }

    public function test_sandbox_checkout_false_forces_production_even_in_local(): void
    {
        config(['mercadopago.sandbox_checkout' => 'false']);
        app()->detectEnvironment(fn () => 'local');

        $service = new MercadoPagoService;

        $this->assertFalse($service->shouldUseSandboxCheckout());
    }
}
