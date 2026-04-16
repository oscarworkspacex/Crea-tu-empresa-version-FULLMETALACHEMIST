<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserRegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_valid_payload_creates_user_and_logs_in(): void
    {
        $response = $this->postJson('/auth/register', [
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'accept_terms' => true,
        ]);

        $response->assertCreated();
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('redirect', route('mi-cuenta'));

        $this->assertTrue(Auth::check());
        $user = User::where('email', 'juan@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->hasRole('user'));
        $this->assertTrue(Hash::check('Password1', $user->password));
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'ya@example.com']);

        $response = $this->postJson('/auth/register', [
            'name' => 'Otro',
            'email' => 'ya@example.com',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'accept_terms' => true,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_weak_password_is_rejected(): void
    {
        $response = $this->postJson('/auth/register', [
            'name' => 'Débil',
            'email' => 'debil@example.com',
            'password' => 'abcdefgh',
            'password_confirmation' => 'abcdefgh',
            'accept_terms' => true,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }

    public function test_terms_must_be_accepted(): void
    {
        $response = $this->postJson('/auth/register', [
            'name' => 'Sin términos',
            'email' => 'sin@example.com',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'accept_terms' => false,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['accept_terms']);
    }
}
