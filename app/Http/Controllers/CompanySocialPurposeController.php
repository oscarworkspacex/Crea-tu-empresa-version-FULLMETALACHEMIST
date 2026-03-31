<?php

namespace App\Http\Controllers;

use App\Services\OpenAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanySocialPurposeController extends Controller
{
    public function __construct(
        private readonly OpenAiService $openAi
    ) {}

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'actividad' => ['required', 'string', 'max:400'],
        ]);

        $systemPrompt = 'Eres abogado corporativo en México. Redactas objetos sociales claros, amplios y legalmente adecuados para actas constitutivas, en español neutro y formal.';

        $userPrompt = $this->buildPrompt($validated['actividad']);

        $content = $this->openAi->chatCompletion($systemPrompt, $userPrompt, 0.3);

        if ($content === null) {
            return response()->json([
                'message' => 'No fue posible generar el objeto social en este momento.',
            ], 502);
        }

        $socialPurpose = $this->sanitizeResult($content);

        if ($socialPurpose === '') {
            return response()->json([
                'message' => 'No fue posible obtener una redacción válida del objeto social.',
            ], 502);
        }

        return response()->json([
            'socialPurpose' => $socialPurpose,
        ]);
    }

    private function buildPrompt(string $actividad): string
    {
        return sprintf(
            "Convierte la siguiente descripción breve de negocio en un objeto social de una sociedad mercantil en México.\n\n".
            "Descripción del usuario: %s\n\n".
            "Instrucciones obligatorias:\n".
            "1) Redacta un solo párrafo en español formal.\n".
            "2) Debe ser amplio y profesional, pero realista y congruente con la actividad indicada.\n".
            "3) Incluye verbos societarios útiles como: constituir, adquirir, comercializar, distribuir, importar, exportar, prestar servicios y celebrar actos relacionados, cuando apliquen.\n".
            "4) Evita lenguaje ambiguo, exageraciones y actividades ilícitas.\n".
            "5) No uses listas, viñetas, encabezados ni notas.\n".
            "6) Responde solo con el texto final del objeto social.",
            trim($actividad)
        );
    }

    private function sanitizeResult(string $content): string
    {
        $clean = trim($content);
        $clean = preg_replace('/^["\']|["\']$/', '', $clean) ?? '';
        $clean = preg_replace('/\s+/', ' ', $clean) ?? '';

        return trim($clean);
    }
}
