<?php

namespace Tests\Feature;

use App\Models\IntakeSubmission;
use App\Models\Payment;
use App\Models\User;
use App\Services\MercadoPagoService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MercadoPagoWebhookTest extends TestCase
{
    use RefreshDatabase;

    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('user');

        $submission = IntakeSubmission::create([
            'user_id' => $user->id,
            'form_data' => ['nombre1' => 'Test'],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $this->payment = Payment::create([
            'payable_type' => IntakeSubmission::class,
            'payable_id' => $submission->id,
            'user_id' => $user->id,
            'amount' => 8500,
            'currency' => 'MXN',
            'status' => 'pending',
            'description' => 'Test',
            'external_reference' => Payment::generateExternalReference(),
        ]);
    }

    public function test_webhook_rejects_invalid_signature(): void
    {
        config(['mercadopago.webhook_secret' => 'test-secret']);

        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('validateWebhookSignature')->andReturn(false);
        });

        $response = $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'payment',
            'data' => ['id' => '12345'],
        ]);

        $response->assertStatus(401);
    }

    public function test_webhook_ignores_non_payment_types(): void
    {
        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('validateWebhookSignature')->andReturn(true);
            $mock->shouldNotReceive('getPaymentInfo');
        });

        $response = $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'plan',
            'data' => ['id' => '12345'],
        ]);

        $response->assertOk();
    }

    public function test_webhook_processes_approved_payment(): void
    {
        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('validateWebhookSignature')->andReturn(true);
            $mock->shouldReceive('getPaymentInfo')
                ->with('12345')
                ->andReturn([
                    'id' => 12345,
                    'status' => 'approved',
                    'status_detail' => 'accredited',
                    'external_reference' => $this->payment->external_reference,
                    'transaction_amount' => 8500,
                    'currency_id' => 'MXN',
                ]);
        });

        $response = $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'payment',
            'data' => ['id' => '12345'],
        ]);

        $response->assertOk();

        $this->payment->refresh();
        $this->assertSame('approved', $this->payment->status);
        $this->assertSame('12345', $this->payment->mp_payment_id);
        $this->assertNotNull($this->payment->paid_at);

        $this->payment->payable->refresh();
        $this->assertSame('paid', $this->payment->payable->payment_status);
    }

    public function test_webhook_skips_already_approved_payment(): void
    {
        $this->payment->update([
            'status' => 'approved',
            'mp_payment_id' => '99999',
            'paid_at' => now(),
        ]);

        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('validateWebhookSignature')->andReturn(true);
            $mock->shouldReceive('getPaymentInfo')
                ->with('12345')
                ->andReturn([
                    'id' => 12345,
                    'status' => 'approved',
                    'external_reference' => $this->payment->external_reference,
                ]);
        });

        $response = $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'payment',
            'data' => ['id' => '12345'],
        ]);

        $response->assertOk();

        $this->payment->refresh();
        $this->assertSame('99999', $this->payment->mp_payment_id);
    }

    public function test_webhook_handles_rejected_payment(): void
    {
        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('validateWebhookSignature')->andReturn(true);
            $mock->shouldReceive('getPaymentInfo')
                ->with('12345')
                ->andReturn([
                    'id' => 12345,
                    'status' => 'rejected',
                    'status_detail' => 'cc_rejected_insufficient_amount',
                    'external_reference' => $this->payment->external_reference,
                ]);
        });

        $response = $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'payment',
            'data' => ['id' => '12345'],
        ]);

        $response->assertOk();

        $this->payment->refresh();
        $this->assertSame('rejected', $this->payment->status);
        $this->assertNull($this->payment->paid_at);
    }

    public function test_webhook_returns_200_for_missing_external_reference(): void
    {
        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('validateWebhookSignature')->andReturn(true);
            $mock->shouldReceive('getPaymentInfo')
                ->with('12345')
                ->andReturn([
                    'id' => 12345,
                    'status' => 'approved',
                ]);
        });

        $response = $this->postJson('/api/webhooks/mercadopago', [
            'type' => 'payment',
            'data' => ['id' => '12345'],
        ]);

        $response->assertOk();
    }
}
