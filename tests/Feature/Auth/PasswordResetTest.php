<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_send_reset_link_dispatches_notification_for_existing_user(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'cliente@example.com']);

        $response = $this->postJson('/auth/password/forgot', [
            'email' => 'cliente@example.com',
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_send_reset_link_returns_generic_response_for_unknown_email(): void
    {
        Notification::fake();

        $response = $this->postJson('/auth/password/forgot', [
            'email' => 'noexiste@example.com',
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);
        Notification::assertNothingSent();
    }

    public function test_reset_with_valid_token_updates_password_and_logs_in(): void
    {
        $user = User::factory()->create([
            'email' => 'cliente@example.com',
            'password' => Hash::make('OldPassword1'),
        ]);
        $user->assignRole('user');

        $token = Password::createToken($user);

        $response = $this->postJson('/auth/password/reset', [
            'token' => $token,
            'email' => 'cliente@example.com',
            'password' => 'NewPassword1',
            'password_confirmation' => 'NewPassword1',
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('redirect', route('mi-cuenta'));

        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword1', $user->password));
        $this->assertTrue(Auth::check());
        $this->assertSame($user->id, Auth::id());
    }

    public function test_reset_with_invalid_token_is_rejected(): void
    {
        User::factory()->create(['email' => 'cliente@example.com']);

        $response = $this->postJson('/auth/password/reset', [
            'token' => 'invalid-token',
            'email' => 'cliente@example.com',
            'password' => 'NewPassword1',
            'password_confirmation' => 'NewPassword1',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
        $this->assertFalse(Auth::check());
    }

    public function test_reset_validates_password_strength(): void
    {
        $user = User::factory()->create(['email' => 'cliente@example.com']);
        $token = Password::createToken($user);

        $response = $this->postJson('/auth/password/reset', [
            'token' => $token,
            'email' => 'cliente@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }
}
