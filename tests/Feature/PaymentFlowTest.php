<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\IntakeSubmission;
use App\Models\Payment;
use App\Models\User;
use App\Services\MercadoPagoService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private IntakeSubmission $submission;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->user = User::factory()->create();
        $this->user->assignRole('user');

        $this->submission = IntakeSubmission::create([
            'user_id' => $this->user->id,
            'form_data' => [
                'nombre1' => 'Test SA',
                'tipoSociedad' => 'sacv',
                'capitalTotal' => 50000,
                'socios' => [['nombre' => 'Socio 1']],
            ],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        AppSetting::setValue('payments_enabled', '1');
        AppSetting::setValue('payment_amount', '8500');
        AppSetting::setValue('payment_description', 'Constitución de sociedad mercantil');
        AppSetting::setValue('payment_currency', 'MXN');
    }

    public function test_guest_cannot_access_payment_show(): void
    {
        $response = $this->getJson("/api/payment/{$this->submission->id}");

        $response->assertUnauthorized();
    }

    public function test_user_can_view_payment_info_for_own_submission(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson("/api/payment/{$this->submission->id}");

        $response->assertOk()
            ->assertJsonPath('already_paid', false)
            ->assertJsonPath('payment.amount', 8500)
            ->assertJsonPath('payment.currency', 'MXN');
    }

    public function test_other_user_cannot_view_payment_info(): void
    {
        $otherUser = User::factory()->create();
        $otherUser->assignRole('user');

        $response = $this->actingAs($otherUser)
            ->getJson("/api/payment/{$this->submission->id}");

        $response->assertForbidden();
    }

    public function test_already_paid_submission_returns_already_paid(): void
    {
        $this->submission->update(['payment_status' => 'paid']);

        $response = $this->actingAs($this->user)
            ->getJson("/api/payment/{$this->submission->id}");

        $response->assertOk()
            ->assertJsonPath('already_paid', true);
    }

    public function test_create_preference_requires_auth(): void
    {
        $response = $this->postJson("/api/payment/{$this->submission->id}/preference");

        $response->assertUnauthorized();
    }

    public function test_create_preference_rejects_other_user(): void
    {
        $otherUser = User::factory()->create();
        $otherUser->assignRole('user');

        $response = $this->actingAs($otherUser)
            ->postJson("/api/payment/{$this->submission->id}/preference");

        $response->assertForbidden();
    }

    public function test_create_preference_rejects_already_paid(): void
    {
        $this->submission->update(['payment_status' => 'paid']);

        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldNotReceive('createPreference');
        });

        $response = $this->actingAs($this->user)
            ->postJson("/api/payment/{$this->submission->id}/preference");

        $response->assertStatus(409);
    }

    public function test_create_preference_returns_503_when_not_configured(): void
    {
        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->andReturn(false);
        });

        $response = $this->actingAs($this->user)
            ->postJson("/api/payment/{$this->submission->id}/preference");

        $response->assertStatus(503);
    }

    public function test_create_preference_cancels_previous_pending_payments(): void
    {
        $oldPayment = Payment::create([
            'payable_type' => IntakeSubmission::class,
            'payable_id' => $this->submission->id,
            'user_id' => $this->user->id,
            'amount' => 8500,
            'currency' => 'MXN',
            'status' => 'pending',
            'description' => 'Test',
            'external_reference' => Payment::generateExternalReference(),
        ]);

        $this->mock(MercadoPagoService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->andReturn(true);
            $mock->shouldReceive('createPreference')->once()->andReturn([
                'preference_id' => 'PREF_123',
                'init_point' => 'https://mp.com/pay',
                'sandbox_init_point' => 'https://sandbox.mp.com/pay',
            ]);
        });

        $response = $this->actingAs($this->user)
            ->postJson("/api/payment/{$this->submission->id}/preference");

        $response->assertOk()
            ->assertJsonPath('init_point', 'https://mp.com/pay');

        $oldPayment->refresh();
        $this->assertSame('cancelled', $oldPayment->status);

        $this->assertDatabaseCount('payments', 2);
    }

    public function test_show_by_reference_requires_auth(): void
    {
        $response = $this->getJson('/api/payment/reference/PAY-NONEXISTENT');

        $response->assertUnauthorized();
    }

    public function test_show_by_reference_returns_404_for_other_user(): void
    {
        $payment = Payment::create([
            'payable_type' => IntakeSubmission::class,
            'payable_id' => $this->submission->id,
            'user_id' => $this->user->id,
            'amount' => 8500,
            'currency' => 'MXN',
            'status' => 'pending',
            'description' => 'Test',
            'external_reference' => Payment::generateExternalReference(),
        ]);

        $otherUser = User::factory()->create();
        $otherUser->assignRole('user');

        $response = $this->actingAs($otherUser)
            ->getJson("/api/payment/reference/{$payment->external_reference}");

        $response->assertNotFound();
    }

    public function test_show_by_reference_returns_payment_data(): void
    {
        $payment = Payment::create([
            'payable_type' => IntakeSubmission::class,
            'payable_id' => $this->submission->id,
            'user_id' => $this->user->id,
            'amount' => 8500,
            'currency' => 'MXN',
            'status' => 'approved',
            'description' => 'Constitución',
            'external_reference' => Payment::generateExternalReference(),
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/api/payment/reference/{$payment->external_reference}");

        $response->assertOk()
            ->assertJsonPath('payment.status', 'approved')
            ->assertJsonPath('payment.amount', '8500.00')
            ->assertJsonStructure(['payment', 'submission']);
    }

    public function test_payment_status_endpoint_returns_enabled_status(): void
    {
        $response = $this->getJson('/api/payment-status');

        $response->assertOk()
            ->assertJsonPath('payments_enabled', true);
    }
}
