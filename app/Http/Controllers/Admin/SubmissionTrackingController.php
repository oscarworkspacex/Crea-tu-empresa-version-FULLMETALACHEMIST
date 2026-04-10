<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IntakeSubmission;
use App\Models\SubmissionTrackingLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubmissionTrackingController extends Controller
{
    public function update(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $maxStep = max(array_keys(IntakeSubmission::TRACKING_STEPS));

        $validated = $request->validate([
            'tracking_step' => ['required', 'integer', 'min:1', 'max:'.$maxStep],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $previousStep = $submission->tracking_step;
        $newStep = $validated['tracking_step'];

        $submission->update(['tracking_step' => $newStep]);

        SubmissionTrackingLog::create([
            'intake_submission_id' => $submission->id,
            'step' => $newStep,
            'action' => $newStep > $previousStep ? 'avanzó' : ($newStep < $previousStep ? 'retrocedió' : 'actualizado'),
            'note' => $validated['note'] ?? null,
            'changed_by' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Paso de seguimiento actualizado.',
            'tracking_step' => $newStep,
        ]);
    }

    public function show(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $submission->load('trackingLogs.changedByUser:id,name');

        return response()->json([
            'tracking_step' => $submission->tracking_step,
            'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
            'logs' => $submission->trackingLogs->map(fn ($log) => [
                'id' => $log->id,
                'step' => $log->step,
                'step_label' => IntakeSubmission::TRACKING_STEPS[$log->step] ?? "Paso {$log->step}",
                'action' => $log->action,
                'note' => $log->note,
                'changed_by' => $log->changedByUser?->name ?? 'Sistema',
                'created_at' => $log->created_at->format('d/m/Y H:i'),
            ]),
        ]);
    }
}
