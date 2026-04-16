<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->postJson('/auth/logout');

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $this->assertFalse(Auth::check());
    }

    public function test_guest_cannot_logout(): void
    {
        $response = $this->postJson('/auth/logout');

        $response->assertStatus(401);
    }
}
