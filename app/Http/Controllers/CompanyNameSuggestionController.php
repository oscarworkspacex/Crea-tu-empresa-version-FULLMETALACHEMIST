<?php

namespace App\Http\Controllers;

use App\Services\OpenAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyNameSuggestionController extends Controller
{
    public function __construct(
        private readonly OpenAiService $openAi
    ) {}

    public function suggest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'giro' => ['required', 'string', 'max:120'],
        ]);

        $systemPrompt = 'Eres un asistente experto en naming corporativo. Tu prioridad es generar nombres originales, no obvios, sin repeticiones y evitando fórmulas genéricas.';

        $userPrompt = sprintf(
            "Genera exactamente 3 opciones de nombres de empresa en español para un negocio del giro: %s. ".
            "Deben sonar profesionales, memorables, creativas y aptas para marca, evitando propuestas obvias o genéricas. ".
            "No uses nombres repetidos entre sí ni patrones comunes como: 'Grupo + giro', 'giro + Integral', 'Servicios [giro]', 'Soluciones [giro]' o variaciones similares. ".
            "Propón nombres distintivos, originales y con baja probabilidad de estar ocupados por otras empresas. ".
            "Evita copiar marcas conocidas o nombres ampliamente utilizados. ".
            "Responde únicamente con 3 líneas, una opción por línea, sin explicación adicional.",
            $validated['giro']
        );

        $content = $this->openAi->chatCompletion($systemPrompt, $userPrompt, 0.8);

        if ($content === null) {
            return response()->json([
                'message' => 'No fue posible generar sugerencias en este momento.',
            ], 502);
        }

        $suggestions = $this->extractSuggestions($content);
        $suggestions = $this->ensureMinimumSuggestions($suggestions, $validated['giro']);

        return response()->json([
            'suggestions' => array_slice($suggestions, 0, 3),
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

    /**
     * @param list<string> $suggestions
     * @return list<string>
     */
    private function ensureMinimumSuggestions(array $suggestions, string $giro): array
    {
        $unique = array_values(array_unique($suggestions));
        $fallback = Str::title(trim($giro));
        $fallbackOptions = [
            "Nova {$fallback}",
            "Grupo {$fallback} Prime",
            "{$fallback} Integral",
        ];

        foreach ($fallbackOptions as $option) {
            if (! in_array($option, $unique, true)) {
                $unique[] = $option;
            }
            if (count($unique) >= 3) {
                break;
            }
        }

        return $unique;
    }
}
