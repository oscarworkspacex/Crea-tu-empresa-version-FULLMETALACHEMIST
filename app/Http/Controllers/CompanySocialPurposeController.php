<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CompanySocialPurposeController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'actividad' => ['required', 'string', 'max:400'],
        ]);

        $apiKey = (string) config('services.openai.key');
        $model = (string) config('services.openai.model', 'gpt-4o-mini');

        if ($apiKey === '') {
            return response()->json([
                'message' => 'No hay clave de API de OpenAI configurada.',
            ], 500);
        }

        $response = Http::withOptions([
            'verify' => config('services.outbound_ssl.verify', true),
        ])
            ->withToken($apiKey)
            ->timeout(25)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0.3,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Eres abogado corporativo en México. Redactas objetos sociales claros, amplios y legalmente adecuados para actas constitutivas, en español neutro y formal.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $this->buildPrompt($validated['actividad']),
                    ],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'No fue posible generar el objeto social en este momento.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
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
