<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CompanySocialPurposeControllerTest extends TestCase
{
    public function test_generates_social_purpose_from_activity(): void
    {
        config()->set('services.openai.key', 'test-openai-key');
        config()->set('services.openai.model', 'gpt-4o-mini');

        Http::fake([
            'https://api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'La elaboración, comercialización y distribución de productos alimenticios, así como la prestación de servicios relacionados con la industria de alimentos.',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/api/company-social-purpose', [
            'actividad' => 'vendo quesadillas',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['socialPurpose'])
            ->assertJson([
                'socialPurpose' => 'La elaboración, comercialización y distribución de productos alimenticios, así como la prestación de servicios relacionados con la industria de alimentos.',
            ]);
    }

    public function test_validates_required_activity(): void
    {
        config()->set('services.openai.key', 'test-openai-key');

        $response = $this->postJson('/api/company-social-purpose', [
            'actividad' => '',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['actividad']);
    }

    public function test_returns_error_when_openai_fails(): void
    {
        config()->set('services.openai.key', 'test-openai-key');
        config()->set('services.openai.model', 'gpt-4o-mini');

        Http::fake([
            'https://api.openai.com/v1/chat/completions' => Http::response([], 500),
        ]);

        $response = $this->postJson('/api/company-social-purpose', [
            'actividad' => 'vendo quesadillas',
        ]);

        $response
            ->assertStatus(502)
            ->assertJson([
                'message' => 'No fue posible generar el objeto social en este momento.',
            ]);
    }
}
