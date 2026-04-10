<?php

namespace Tests\Feature;

use App\Models\IntakeSubmission;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_returns_recent_submissions_as_json_array(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $client = User::factory()->create();
        $client->assignRole('user');
        IntakeSubmission::create([
            'user_id' => $client->id,
            'form_data' => ['nombre1' => 'Empresa X'],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->getJson('/admin/api/dashboard');

        $response->assertOk();
        $decoded = $response->decodeResponseJson()->json();
        $this->assertArrayHasKey('recent_submissions', $decoded);
        $this->assertIsArray($decoded['recent_submissions']);
        $this->assertCount(1, $decoded['recent_submissions']);
        $this->assertSame($client->name, $decoded['recent_submissions'][0]['client_name']);
    }
}
