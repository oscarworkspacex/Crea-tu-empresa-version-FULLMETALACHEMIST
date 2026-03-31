<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAiService
{
    public function chatCompletion(string $systemPrompt, string $userPrompt, float $temperature = 0.3): ?string
    {
        $apiKey = (string) config('services.openai.key');
        $model = (string) config('services.openai.model', 'gpt-4o-mini');

        if ($apiKey === '') {
            return null;
        }

        $response = Http::withOptions([
            'verify' => config('services.outbound_ssl.verify', true),
        ])
            ->withToken($apiKey)
            ->timeout(25)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => $temperature,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

        if ($response->failed()) {
            return null;
        }

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }
}
