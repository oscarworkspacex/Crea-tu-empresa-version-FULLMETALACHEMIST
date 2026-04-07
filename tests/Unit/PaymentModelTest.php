<?php

namespace Tests\Unit;

use App\Models\IntakeSubmission;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentModelTest extends TestCase
{
    use RefreshDatabase;

    private Payment $payment;

    private IntakeSubmission $submission;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('user');

        $this->submission = IntakeSubmission::create([
            'user_id' => $user->id,
            'form_data' => ['nombre1' => 'Test'],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $this->payment = Payment::create([
            'payable_type' => IntakeSubmission::class,
            'payable_id' => $this->submission->id,
            'user_id' => $user->id,
            'amount' => 8500,
            'currency' => 'MXN',
            'status' => 'pending',
            'description' => 'Test',
            'external_reference' => Payment::generateExternalReference(),
        ]);
    }

    public function test_generate_external_reference_is_unique_format(): void
    {
        $ref = Payment::generateExternalReference();

        $this->assertStringStartsWith('PAY-', $ref);
        $this->assertSame(24, strlen($ref));
    }

    public function test_mark_as_approved_sets_correct_fields(): void
    {
        $this->payment->markAsApproved('MP-123', [
            'status' => 'approved',
            'status_detail' => 'accredited',
        ]);

        $this->payment->refresh();
        $this->assertSame('approved', $this->payment->status);
        $this->assertSame('MP-123', $this->payment->mp_payment_id);
        $this->assertSame('approved', $this->payment->mp_status);
        $this->assertSame('accredited', $this->payment->mp_status_detail);
        $this->assertNotNull($this->payment->paid_at);
    }

    public function test_mark_as_approved_syncs_payable_status(): void
    {
        $this->payment->markAsApproved('MP-123', ['status' => 'approved']);

        $this->submission->refresh();
        $this->assertSame('paid', $this->submission->payment_status);
    }

    public function test_mark_as_rejected_does_not_set_paid_at(): void
    {
        $this->payment->markAsRejected('MP-456', [
            'status' => 'rejected',
            'status_detail' => 'cc_rejected_insufficient_amount',
        ]);

        $this->payment->refresh();
        $this->assertSame('rejected', $this->payment->status);
        $this->assertNull($this->payment->paid_at);
    }

    public function test_mark_as_pending_preserves_pending_status(): void
    {
        $this->payment->markAsPending('MP-789', [
            'status' => 'in_process',
            'status_detail' => 'pending_contingency',
        ]);

        $this->payment->refresh();
        $this->assertSame('pending', $this->payment->status);
        $this->assertSame('in_process', $this->payment->mp_status);
    }

    public function test_payable_relationship_returns_submission(): void
    {
        $payable = $this->payment->payable;

        $this->assertInstanceOf(IntakeSubmission::class, $payable);
        $this->assertSame($this->submission->id, $payable->id);
    }

    public function test_scopes_filter_correctly(): void
    {
        Payment::create([
            'payable_type' => IntakeSubmission::class,
            'payable_id' => $this->submission->id,
            'user_id' => $this->submission->user_id,
            'amount' => 100,
            'currency' => 'MXN',
            'status' => 'approved',
            'description' => 'Approved test',
            'external_reference' => Payment::generateExternalReference(),
            'paid_at' => now(),
        ]);

        $this->assertSame(1, Payment::approved()->count());
        $this->assertSame(1, Payment::pending()->count());
        $this->assertSame(0, Payment::rejected()->count());
    }

    public function test_mp_response_is_cast_to_array(): void
    {
        $this->payment->update(['mp_response' => ['status' => 'approved', 'id' => 123]]);
        $this->payment->refresh();

        $this->assertIsArray($this->payment->mp_response);
        $this->assertSame('approved', $this->payment->mp_response['status']);
    }

    public function test_sync_payable_status_only_updates_to_paid(): void
    {
        $this->payment->update(['status' => 'rejected']);
        $this->payment->syncPayableStatus();

        $this->submission->refresh();
        $this->assertSame('pending', $this->submission->payment_status);
    }
}
