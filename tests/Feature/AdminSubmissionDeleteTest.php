<?php

namespace Tests\Feature;

use App\Models\IntakeSubmission;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubmissionDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function createSubmissionForClient(User $client): IntakeSubmission
    {
        return IntakeSubmission::create([
            'user_id' => $client->id,
            'form_data' => ['nombre1' => 'Empresa X'],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'submitted_at' => now(),
        ]);
    }

    public function test_admin_can_delete_submission(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $client = User::factory()->create();
        $client->assignRole('user');
        $submission = $this->createSubmissionForClient($client);

        $response = $this->actingAs($admin)->deleteJson("/admin/api/submissions/{$submission->id}");

        $response->assertOk()
            ->assertJsonPath('success', true);
        $this->assertDatabaseMissing('intake_submissions', ['id' => $submission->id]);
    }

    public function test_reviewer_cannot_delete_submission(): void
    {
        $this->seed(RoleSeeder::class);
        $reviewer = User::factory()->create();
        $reviewer->assignRole('reviewer');
        $client = User::factory()->create();
        $client->assignRole('user');
        $submission = $this->createSubmissionForClient($client);

        $response = $this->actingAs($reviewer)->deleteJson("/admin/api/submissions/{$submission->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('intake_submissions', ['id' => $submission->id]);
    }
}
