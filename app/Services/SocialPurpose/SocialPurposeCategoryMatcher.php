<?php

namespace App\Services\SocialPurpose;

use Illuminate\Support\Str;

class SocialPurposeCategoryMatcher
{
    /**
     * @return array{id: string, label: string, guidelines: array<int, string>}|null
     */
    public function match(string $activity): ?array
    {
        $normalizedActivity = $this->normalize($activity);
        if ($normalizedActivity === '') {
            return null;
        }

        $minScore = (int) config('social_purpose_categories.min_match_score', 4);
        $categories = config('social_purpose_categories.categories', []);

        $best = null;
        $bestScore = 0;

        foreach ($categories as $category) {
            $score = $this->scoreCategory($normalizedActivity, $category);
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $this->categoryPayload($category);
            }
        }

        if ($best === null || $bestScore < $minScore) {
            return null;
        }

        return $best;
    }

    /**
     * @param  array<string, mixed>  $category
     */
    public function scoreCategory(string $normalizedActivity, array $category): int
    {
        $score = 0;
        foreach ($category['keywords'] ?? [] as $row) {
            $term = is_array($row) ? (string) ($row['term'] ?? '') : (string) $row;
            $weight = is_array($row) ? (int) ($row['weight'] ?? 1) : 1;
            $normalizedTerm = $this->normalize($term);
            if ($normalizedTerm === '') {
                continue;
            }
            if ($this->termMatches($normalizedActivity, $normalizedTerm)) {
                $score += $weight;
            }
        }

        return $score;
    }

    /**
     * @param  array<string, mixed>  $category
     * @return array{id: string, label: string, guidelines: array<int, string>}
     */
    public function categoryPayload(array $category): array
    {
        return [
            'id' => (string) $category['id'],
            'label' => (string) $category['label'],
            'guidelines' => array_values(array_filter(
                array_map('strval', $category['guidelines'] ?? [])
            )),
        ];
    }

    /**
     * @return array{id: string, label: string, guidelines: array<int, string>}
     */
    public function fallbackPayload(): array
    {
        $fallback = config('social_purpose_categories.fallback', []);

        return [
            'id' => (string) ($fallback['id'] ?? 'generico'),
            'label' => (string) ($fallback['label'] ?? 'Actividad general'),
            'guidelines' => array_values(array_filter(
                array_map('strval', $fallback['guidelines'] ?? [])
            )),
        ];
    }

    public function normalize(string $text): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($text)) ?? '';

        return strtolower(Str::ascii($collapsed));
    }

    private function termMatches(string $normalizedActivity, string $normalizedTerm): bool
    {
        if (str_contains($normalizedTerm, ' ')) {
            return str_contains($normalizedActivity, $normalizedTerm);
        }

        if (strlen($normalizedTerm) <= 3) {
            $quoted = preg_quote($normalizedTerm, '/');

            return (bool) preg_match('/\b'.$quoted.'\b/u', $normalizedActivity);
        }

        return str_contains($normalizedActivity, $normalizedTerm);
    }
}
