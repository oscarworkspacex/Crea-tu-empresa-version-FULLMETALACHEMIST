<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBillingRequest;
use App\Models\IntakeSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['billingProfile', 'intakeSubmissions']);

        $submissions = $user->intakeSubmissions
            ->sortByDesc('submitted_at')
            ->values()
            ->map(fn (IntakeSubmission $s) => [
                'id' => $s->id,
                'project_name' => $this->extractProjectName($s),
                'society_type' => $s->form_data['tipoSociedad'] ?? null,
                'tracking_step' => $s->tracking_step,
                'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
                'review_status' => $s->review_status,
                'submitted_at' => $s->submitted_at?->format('d/m/Y H:i'),
            ]);

        return response()->json([
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
            ],
            'billing' => $user->billingProfile,
            'submissions' => $submissions,
        ]);
    }

    public function updateBilling(UpdateBillingRequest $request): JsonResponse
    {
        $user = $request->user();

        $billingProfile = $user->billingProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $request->validated(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Datos de facturación guardados correctamente.',
            'billing' => $billingProfile,
        ]);
    }

    private function extractProjectName(IntakeSubmission $submission): ?string
    {
        $name = $submission->form_data['proyectoNombre'] ?? null;

        if (! is_string($name)) {
            return null;
        }

        $name = trim($name);

        return $name === '' ? null : $name;
    }
}
