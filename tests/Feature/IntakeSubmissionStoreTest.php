<?php

namespace Tests\Feature;

use App\Models\IntakeSubmission;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntakeSubmissionStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_store_intake_submission(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('user');

        $formData = [
            'proyectoNombre' => 'Mi cafetería',
            'nombre1' => 'Empresa Demo SA',
            'tipoSociedad' => 'sacv',
            'capitalRows' => [['nombre' => 'Accionista 1', 'partes' => 50, 'valor' => 50000]],
            'socios' => [['nombre' => 'Juan', 'email' => 'juan@example.com', 'documentos' => []]],
        ];

        $response = $this->actingAs($user)->postJson('/api/intake/submissions', [
            'form_data' => $formData,
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['id', 'message']);

        $this->assertDatabaseHas('intake_submissions', [
            'user_id' => $user->id,
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
        ]);

        $submission = IntakeSubmission::first();
        $this->assertNotNull($submission->submitted_at);
        $this->assertSame('Empresa Demo SA', $submission->form_data['nombre1']);
        $this->assertSame('Mi cafetería', $submission->form_data['proyectoNombre']);
    }

    public function test_proyecto_nombre_cannot_exceed_120_characters(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('user');

        $formData = [
            'nombre1' => 'X',
            'tipoSociedad' => 'sacv',
            'proyectoNombre' => str_repeat('a', 121),
            'capitalRows' => [['nombre' => 'A', 'partes' => 100, 'valor' => 1000]],
            'socios' => [['nombre' => 'Juan', 'email' => 'juan@example.com', 'documentos' => []]],
        ];

        $response = $this->actingAs($user)->postJson('/api/intake/submissions', [
            'form_data' => $formData,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['form_data.proyectoNombre']);
    }

    public function test_guest_cannot_store_intake_submission(): void
    {
        $response = $this->postJson('/api/intake/submissions', [
            'form_data' => ['nombre1' => 'X'],
        ]);

        $response->assertUnauthorized();
    }

    public function test_form_data_is_required(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->postJson('/api/intake/submissions', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['form_data']);
    }
}
