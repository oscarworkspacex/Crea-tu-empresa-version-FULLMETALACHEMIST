<?php

namespace App\Http\Controllers;

use App\Services\SocialPurpose\SocialPurposeGenerationOutcome;
use App\Services\SocialPurpose\SocialPurposeGenerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanySocialPurposeController extends Controller
{
    public function __construct(
        private readonly SocialPurposeGenerationService $socialPurposeGeneration
    ) {}

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'actividad' => ['required', 'string', 'max:400'],
        ]);

        $outcome = $this->socialPurposeGeneration->generate($validated['actividad']);

        if ($outcome->status === SocialPurposeGenerationOutcome::FAILED_OPENAI) {
            return response()->json([
                'message' => 'No fue posible generar el objeto social en este momento.',
            ], 502);
        }

        if ($outcome->status === SocialPurposeGenerationOutcome::FAILED_EMPTY) {
            return response()->json([
                'message' => 'No fue posible obtener una redacción válida del objeto social.',
            ], 502);
        }

        return response()->json([
            'socialPurpose' => $outcome->socialPurpose,
        ]);
    }
}
