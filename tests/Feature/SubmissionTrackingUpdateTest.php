<?php

namespace Tests\Feature;

use App\Models\IntakeSubmission;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionTrackingUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function createSubmissionForClient(User $client): IntakeSubmission
    {
        return IntakeSubmission::create([
            'user_id' => $client->id,
            'form_data' => ['nombre1' => 'Empresa X'],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);
    }

    public function test_reviewer_can_set_tracking_step_to_eight(): void
    {
        $this->seed(RoleSeeder::class);
        $reviewer = User::factory()->create();
        $reviewer->assignRole('reviewer');
        $client = User::factory()->create();
        $client->assignRole('user');
        $submission = $this->createSubmissionForClient($client);

        $response = $this->actingAs($reviewer)->patchJson("/admin/api/submissions/{$submission->id}/tracking", [
            'tracking_step' => 8,
            'note' => null,
        ]);

        $response->assertOk()
            ->assertJsonPath('tracking_step', 8);
        $this->assertSame(8, $submission->fresh()->tracking_step);
    }

    public function test_tracking_step_above_max_is_rejected(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $client = User::factory()->create();
        $client->assignRole('user');
        $submission = $this->createSubmissionForClient($client);

        $response = $this->actingAs($admin)->patchJson("/admin/api/submissions/{$submission->id}/tracking", [
            'tracking_step' => 9,
            'note' => null,
        ]);

        $response->assertUnprocessable();
        $this->assertSame(1, $submission->fresh()->tracking_step);
    }
}
