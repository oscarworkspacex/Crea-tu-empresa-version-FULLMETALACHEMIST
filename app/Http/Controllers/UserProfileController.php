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
                'project_name' => $s->getProjectName(),
                'society_type' => $s->form_data['tipoSociedad'] ?? null,
                'tracking_step' => $s->tracking_step,
                'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
                'payment_status' => $s->payment_status,
                'review_status' => $s->review_status,
                'submitted_at' => $s->submitted_at?->format('d/m/Y H:i'),
            ]);

        return response()->json([
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'has_password' => $user->hasUsablePassword(),
                'has_google' => $user->hasGoogleAccount(),
            ],
            'billing' => $user->billingProfile,
            'submissions' => $submissions,
        ]);
    }

    public function updateBilling(UpdateBillingRequest $request): JsonResponse
    {
        $user = $request->user();

        $billingProfile = $user->billingProfile()->updateOrCreate(
            [],
            $request->validated(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Datos de facturación guardados correctamente.',
            'billing' => $billingProfile,
        ]);
    }

}
