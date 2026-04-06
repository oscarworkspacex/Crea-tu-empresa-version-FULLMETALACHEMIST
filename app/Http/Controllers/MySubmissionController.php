<?php

namespace App\Http\Controllers;

use App\Models\IntakeSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MySubmissionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $submission = IntakeSubmission::where('user_id', $user->id)
            ->latest('submitted_at')
            ->first();

        if (! $submission) {
            return response()->json(['submission' => null]);
        }

        $submission->load('trackingLogs.changedByUser:id,name');

        $companyNames = array_values(array_filter([
            $submission->form_data['nombre1'] ?? null,
            $submission->form_data['nombre2'] ?? null,
            $submission->form_data['nombre3'] ?? null,
        ]));

        $projectName = $submission->form_data['proyectoNombre'] ?? null;
        if (is_string($projectName)) {
            $projectName = trim($projectName);
            $projectName = $projectName === '' ? null : $projectName;
        } else {
            $projectName = null;
        }

        return response()->json([
            'submission' => [
                'id' => $submission->id,
                'project_name' => $projectName,
                'company_names' => $companyNames,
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
