<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_valid_credentials_log_in_and_return_redirect(): void
    {
        $user = User::factory()->create([
            'email' => 'cliente@example.com',
            'password' => Hash::make('Password1'),
        ]);
        $user->assignRole('user');

        $response = $this->postJson('/auth/login', [
            'email' => 'cliente@example.com',
            'password' => 'Password1',
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('redirect', route('mi-cuenta'));
        $this->assertTrue(Auth::check());
        $this->assertSame($user->id, Auth::id());
    }

    public function test_admin_gets_admin_redirect(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('Password1'),
        ]);
        $user->assignRole('admin');

        $response = $this->postJson('/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'Password1',
        ]);

        $response->assertOk();
        $response->assertJsonPath('redirect', route('admin.panel'));
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'cliente@example.com',
            'password' => Hash::make('Password1'),
        ]);

        $response = $this->postJson('/auth/login', [
            'email' => 'cliente@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
        $this->assertFalse(Auth::check());
    }

    public function test_missing_fields_are_rejected(): void
    {
        $response = $this->postJson('/auth/login', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email', 'password']);
    }
}
