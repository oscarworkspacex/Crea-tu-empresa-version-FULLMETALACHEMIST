<?php

namespace Tests\Feature;

use App\Models\IntakeSubmission;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MySubmissionShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_receives_form_data_on_show(): void
    {
        $this->seed(RoleSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('user');

        $other = User::factory()->create();
        $other->assignRole('user');

        $formData = [
            'proyectoNombre' => 'Proyecto cliente',
            'nombre1' => 'Empresa Test SACV',
            'tipoSociedad' => 'sacv',
            'capitalRows' => [['nombre' => 'Accionista 1', 'partes' => 100, 'valor' => 100000]],
            'socios' => [['nombre' => 'Ana', 'email' => 'ana@example.com', 'documentos' => []]],
        ];

        $submission = IntakeSubmission::create([
            'user_id' => $owner->id,
            'form_data' => $formData,
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($owner)->getJson("/api/my-submissions/{$submission->id}");

        $response->assertOk()
            ->assertJsonPath('submission.id', $submission->id)
            ->assertJsonPath('submission.form_data.proyectoNombre', 'Proyecto cliente')
            ->assertJsonPath('submission.form_data.nombre1', 'Empresa Test SACV')
            ->assertJsonStructure(['submission' => ['form_data', 'updated_at']]);
    }

    public function test_non_owner_cannot_view_submission(): void
    {
        $this->seed(RoleSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('user');
        $intruder = User::factory()->create();
        $intruder->assignRole('user');

        $submission = IntakeSubmission::create([
            'user_id' => $owner->id,
            'form_data' => ['nombre1' => 'X', 'tipoSociedad' => 'sacv'],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $this->actingAs($intruder)->getJson("/api/my-submissions/{$submission->id}")
            ->assertForbidden();
    }

    public function test_owner_can_update_project_name_only(): void
    {
        $this->seed(RoleSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('user');

        $formData = [
            'proyectoNombre' => 'Antiguo',
            'nombre1' => 'Empresa Test SACV',
            'tipoSociedad' => 'sacv',
            'capitalRows' => [['nombre' => 'Accionista 1', 'partes' => 100, 'valor' => 100000]],
            'socios' => [['nombre' => 'Ana', 'email' => 'ana@example.com', 'documentos' => []]],
        ];

        $submission = IntakeSubmission::create([
            'user_id' => $owner->id,
            'form_data' => $formData,
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($owner)->patchJson("/api/my-submissions/{$submission->id}/project-name", [
            'project_name' => '  Nuevo nombre  ',
        ]);

        $response->assertOk()
            ->assertJsonPath('project_name', 'Nuevo nombre');

        $submission->refresh();
        $this->assertSame('Nuevo nombre', $submission->form_data['proyectoNombre']);
        $this->assertSame('Empresa Test SACV', $submission->form_data['nombre1']);
    }

    public function test_non_owner_cannot_update_project_name(): void
    {
        $this->seed(RoleSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('user');
        $intruder = User::factory()->create();
        $intruder->assignRole('user');

        $submission = IntakeSubmission::create([
            'user_id' => $owner->id,
            'form_data' => [
                'proyectoNombre' => 'X',
                'nombre1' => 'Co',
                'tipoSociedad' => 'sacv',
                'capitalRows' => [['nombre' => 'A', 'partes' => 100, 'valor' => 1000]],
                'socios' => [['nombre' => 'Ana', 'email' => 'a@a.com', 'documentos' => []]],
            ],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $this->actingAs($intruder)->patchJson("/api/my-submissions/{$submission->id}/project-name", [
            'project_name' => 'Robo',
        ])->assertForbidden();
    }

    public function test_project_name_update_validates_max_length(): void
    {
        $this->seed(RoleSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('user');

        $submission = IntakeSubmission::create([
            'user_id' => $owner->id,
            'form_data' => [
                'nombre1' => 'Co',
                'tipoSociedad' => 'sacv',
                'capitalRows' => [['nombre' => 'A', 'partes' => 100, 'valor' => 1000]],
                'socios' => [['nombre' => 'Ana', 'email' => 'a@a.com', 'documentos' => []]],
            ],
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        $this->actingAs($owner)->patchJson("/api/my-submissions/{$submission->id}/project-name", [
            'project_name' => str_repeat('a', 121),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['project_name']);
    }
}
