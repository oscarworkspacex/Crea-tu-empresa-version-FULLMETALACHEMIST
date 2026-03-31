<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CompanyNameSuggestionController extends Controller
{
    public function suggest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'giro' => ['required', 'string', 'max:120'],
        ]);

        $apiKey = (string) config('services.openai.key');
        $model = (string) config('services.openai.model', 'gpt-4o-mini');

        if ($apiKey === '') {
            return response()->json([
                'message' => 'No hay clave de API de OpenAI configurada.',
            ], 500);
        }

        $prompt = sprintf(
            "Genera exactamente 3 opciones de nombres de empresa en español para un negocio del giro: %s. ".
            "Deben sonar profesionales, memorables, creativas y aptas para marca, evitando propuestas obvias o genéricas. ".
            "No uses nombres repetidos entre sí ni patrones comunes como: 'Grupo + giro', 'giro + Integral', 'Servicios [giro]', 'Soluciones [giro]' o variaciones similares. ".
            "Propón nombres distintivos, originales y con baja probabilidad de estar ocupados por otras empresas. ".
            "Evita copiar marcas conocidas o nombres ampliamente utilizados. ".
            "Responde únicamente con 3 líneas, una opción por línea, sin explicación adicional.",
            $validated['giro']
        );

        $response = Http::withOptions([
            'verify' => config('services.outbound_ssl.verify', true),
        ])
            ->withToken($apiKey)
            ->timeout(25)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0.8,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Eres un asistente experto en naming corporativo. Tu prioridad es generar nombres originales, no obvios, sin repeticiones y evitando fórmulas genéricas.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'No fue posible generar sugerencias en este momento.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $suggestions = $this->extractSuggestions($content);

        if (count($suggestions) < 3) {
            $fallback = Str::title(trim($validated['giro']));
            $suggestions = [
                "Nova {$fallback}",
                "Grupo {$fallback} Prime",
                "{$fallback} Integral",
            ];
        }

        $uniqueSuggestions = array_values(array_unique($suggestions));
        $fallback = Str::title(trim($validated['giro']));
        $fallbackOptions = [
            "Nova {$fallback}",
            "Grupo {$fallback} Prime",
            "{$fallback} Integral",
        ];

        foreach ($fallbackOptions as $option) {
            if (!in_array($option, $uniqueSuggestions, true)) {
                $uniqueSuggestions[] = $option;
            }
            if (count($uniqueSuggestions) >= 3) {
                break;
            }
        }

        return response()->json([
            'suggestions' => array_slice($uniqueSuggestions, 0, 3),
        ]);
    }

    /**
     * @return list<string>
     */
    private function extractSuggestions(string $content): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($content)) ?: [];
        $cleaned = [];

        foreach ($lines as $line) {
            $name = trim($line);
            $name = preg_replace('/^\d+[\)\.\-\:]\s*/', '', $name ?? '') ?? '';
            $name = preg_replace('/^[-*•]\s*/', '', $name) ?? '';
            $name = trim($name, " \t\n\r\0\x0B\"'");

            if ($name !== '') {
                $cleaned[] = $name;
            }
        }

        return $cleaned;
    }
}
