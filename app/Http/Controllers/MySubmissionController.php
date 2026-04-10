<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMySubmissionProjectNameRequest;
use App\Models\IntakeSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MySubmissionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $submissions = IntakeSubmission::where('user_id', $user->id)
            ->latest('submitted_at')
            ->get()
            ->map(fn (IntakeSubmission $s) => [
                'id' => $s->id,
                'project_name' => $s->getProjectName(),
                'company_names' => $s->getCompanyNames(),
                'society_type' => $s->form_data['tipoSociedad'] ?? null,
                'tracking_step' => $s->tracking_step,
                'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
                'payment_status' => $s->payment_status,
                'review_status' => $s->review_status,
                'submitted_at' => $s->submitted_at?->format('d/m/Y H:i'),
            ]);

        return response()->json(['submissions' => $submissions]);
    }

    public function show(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if ($submission->user_id !== $user->id) {
            abort(403, 'No tienes acceso a esta solicitud.');
        }

        $submission->load('trackingLogs.changedByUser:id,name');

        return response()->json([
            'submission' => [
                'id' => $submission->id,
                'project_name' => $submission->getProjectName(),
                'company_names' => $submission->getCompanyNames(),
                'society_type' => $submission->form_data['tipoSociedad'] ?? null,
                'form_data' => $submission->form_data,
                'tracking_step' => $submission->tracking_step,
                'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
                'payment_status' => $submission->payment_status,
                'review_status' => $submission->review_status,
                'submitted_at' => $submission->submitted_at?->format('d/m/Y H:i'),
                'updated_at' => $submission->updated_at?->format('d/m/Y H:i'),
                'logs' => $submission->trackingLogs->map(fn ($log) => [
                    'id' => $log->id,
                    'step' => $log->step,
                    'step_label' => IntakeSubmission::TRACKING_STEPS[$log->step] ?? "Paso {$log->step}",
                    'action' => $log->action,
                    'note' => $log->note,
                    'changed_by' => $log->changedByUser?->name ?? 'Sistema',
                    'created_at' => $log->created_at->format('d/m/Y H:i'),
                ]),
            ],
        ]);
    }

    public function updateProjectName(UpdateMySubmissionProjectNameRequest $request, IntakeSubmission $submission): JsonResponse
    {
        $trimmed = trim((string) ($request->validated('project_name') ?? ''));
        $formData = $submission->form_data ?? [];
        $formData['proyectoNombre'] = $trimmed;
        $submission->update(['form_data' => $formData]);

        return response()->json([
            'project_name' => $submission->fresh()->getProjectName(),
        ]);
    }

    /**
     * Legacy endpoint: returns only the latest submission for backward compatibility.
     */
    public function latest(Request $request): JsonResponse
    {
        $user = $request->user();

        $submission = IntakeSubmission::where('user_id', $user->id)
            ->latest('submitted_at')
            ->first();

        if (! $submission) {
            return response()->json(['submission' => null]);
        }

        $submission->load('trackingLogs.changedByUser:id,name');

        return response()->json([
            'submission' => [
                'id' => $submission->id,
                'project_name' => $submission->getProjectName(),
                'company_names' => $submission->getCompanyNames(),
                'society_type' => $submission->form_data['tipoSociedad'] ?? null,
                'tracking_step' => $submission->tracking_step,
                'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
                'submitted_at' => $submission->submitted_at?->format('d/m/Y H:i'),
                'logs' => $submission->trackingLogs->map(fn ($log) => [
                    'id' => $log->id,
                    'step' => $log->step,
                    'step_label' => IntakeSubmission::TRACKING_STEPS[$log->step] ?? "Paso {$log->step}",
                    'action' => $log->action,
                    'note' => $log->note,
                    'changed_by' => $log->changedByUser?->name ?? 'Sistema',
                    'created_at' => $log->created_at->format('d/m/Y H:i'),
                ]),
            ],
        ]);
    }
}
