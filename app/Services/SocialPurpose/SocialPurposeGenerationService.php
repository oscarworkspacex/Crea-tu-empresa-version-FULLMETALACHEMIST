<?php

namespace App\Services\SocialPurpose;

use App\Services\OpenAiService;

class SocialPurposeGenerationService
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
Eres abogado corporativo en México. Redactas objetos sociales claros, amplios y legalmente adecuados para actas constitutivas de sociedades mercantiles, en español formal y neutro.
No inventes regulaciones específicas ni prometas autorizaciones que el usuario no tenga. Mantén el texto prudente y típico de minuta mercantil.
PROMPT;

    public function __construct(
        private readonly OpenAiService $openAi,
        private readonly SocialPurposeCategoryMatcher $categoryMatcher,
    ) {}

    public function generate(string $activity): SocialPurposeGenerationOutcome
    {
        $activity = trim($activity);
        if ($activity === '') {
            return SocialPurposeGenerationOutcome::emptyResult();
        }

        $matched = $this->categoryMatcher->match($activity);
        $template = $matched ?? $this->categoryMatcher->fallbackPayload();

        $userPrompt = $this->buildUserPrompt($activity, $template);

        $content = $this->openAi->chatCompletion(self::SYSTEM_PROMPT, $userPrompt, 0.3);

        if ($content === null) {
            return SocialPurposeGenerationOutcome::openAiFailed();
        }

        $socialPurpose = $this->sanitizeResult($content);

        return $socialPurpose !== ''
            ? SocialPurposeGenerationOutcome::success($socialPurpose)
            : SocialPurposeGenerationOutcome::emptyResult();
    }

    /**
     * @param  array{id: string, label: string, guidelines: array<int, string>}  $template
     */
    private function buildUserPrompt(string $activity, array $template): string
    {
        $label = $template['label'];
        $guidelines = $template['guidelines'];
        $bullets = implode("\n", array_map(
            static fn (string $g): string => '- '.$g,
            $guidelines
        ));

        return <<<PROMPT
La actividad principal descrita por el usuario se clasifica para efectos de redacción como giro: «{$label}». Usa esta clasificación solo como guía interna; no la menciones en el objeto social.

Descripción del usuario:
{$activity}

Pautas de alcance propias de este giro (fusiona su espíritu en la redacción; no las copies literalmente ni como lista numerada en la respuesta):
{$bullets}

Instrucciones obligatorias:
1) Entrega un único párrafo continuo en español formal, sin subtítulos, viñetas, numeraciones ni saltos de sección.
2) El texto debe ser amplio y profesional, congruente con el giro y con la descripción del usuario, usando fórmulas societarias habituales (enunciativas, no limitativas, cuando corresponda).
3) Integra de manera orgánica las ideas de las pautas; puedes ampliar con actividades complementarias lícitas típicas del ramo, sin contradecir la descripción del usuario.
4) Evita lenguaje ambiguo, exageraciones, actividades ilícitas y referencias a permisos o licencias que no procedan genéricamente.
5) No incluyas el nombre de la categoría ni metadatos del sistema.
6) Responde únicamente con el texto final del objeto social.
PROMPT;
    }

    private function sanitizeResult(string $content): string
    {
        $clean = trim($content);
        $clean = preg_replace('/^["\']|["\']$/', '', $clean) ?? '';
        $clean = preg_replace('/\s+/', ' ', $clean) ?? '';

        return trim($clean);
    }
}
