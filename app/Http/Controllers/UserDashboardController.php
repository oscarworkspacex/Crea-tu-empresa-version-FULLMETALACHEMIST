<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\IntakeSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['intakeSubmissions.trackingLogs']);

        $submissions = $user->intakeSubmissions->sortByDesc('submitted_at')->values();
        $activeSubmission = $submissions->first();

        $stats = [
            'projects_count' => $submissions->count(),
            'active_step' => $activeSubmission?->tracking_step ?? 0,
            'total_steps' => count(IntakeSubmission::TRACKING_STEPS),
            'payment_status' => $activeSubmission?->payment_status ?? 'none',
            'days_since' => $activeSubmission?->submitted_at
                ? (int) $activeSubmission->submitted_at->diffInDays(now())
                : null,
        ];

        $pendingActions = $this->buildPendingActions($submissions, $activeSubmission);

        $recentLogs = [];
        if ($activeSubmission) {
            $recentLogs = $activeSubmission->trackingLogs
                ->sortByDesc('created_at')
                ->take(5)
                ->values()
                ->map(fn ($log) => [
                    'id' => $log->id,
                    'step' => $log->step,
                    'step_label' => IntakeSubmission::TRACKING_STEPS[$log->step] ?? "Paso {$log->step}",
                    'action' => $log->action,
                    'note' => $log->note,
                    'created_at' => $log->created_at->format('d/m/Y H:i'),
                    'created_at_diff' => $log->created_at->diffForHumans(),
                ]);
        }

        $activeSubmissionData = null;
        if ($activeSubmission) {
            $activeSubmissionData = [
                'id' => $activeSubmission->id,
                'project_name' => $activeSubmission->getProjectName(),
                'society_type' => $activeSubmission->form_data['tipoSociedad'] ?? null,
                'tracking_step' => $activeSubmission->tracking_step,
                'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
                'payment_status' => $activeSubmission->payment_status,
                'review_status' => $activeSubmission->review_status,
                'submitted_at' => $activeSubmission->submitted_at?->format('d/m/Y H:i'),
            ];
        }

        return response()->json([
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
            ],
            'stats' => $stats,
            'active_submission' => $activeSubmissionData,
            'pending_actions' => $pendingActions,
            'recent_logs' => $recentLogs,
            'payment_amount' => AppSetting::paymentAmount(),
            'payment_currency' => AppSetting::paymentCurrency(),
        ]);
    }

    private function buildPendingActions($submissions, $activeSubmission): array
    {
        $actions = [];

        if ($submissions->isEmpty()) {
            $actions[] = [
                'type' => 'create',
                'icon' => 'plus',
                'title' => 'Crea tu primera solicitud',
                'description' => 'Inicia el proceso de constitución de tu empresa completando el formulario.',
                'action_url' => '/iniciar-sesion',
                'action_label' => 'Comenzar ahora',
            ];

            return $actions;
        }

        if ($activeSubmission && $activeSubmission->payment_status === 'pending') {
            $actions[] = [
                'type' => 'payment',
                'icon' => 'credit-card',
                'title' => 'Completa tu pago',
                'description' => 'Tu solicitud requiere un pago para continuar el proceso.',
                'action_url' => '/mi-cuenta/pagos',
                'action_label' => 'Ver pagos',
            ];
        }

        if ($activeSubmission && $activeSubmission->tracking_step >= 4 && $activeSubmission->tracking_step < 5) {
            $actions[] = [
                'type' => 'review',
                'icon' => 'eye',
                'title' => 'Revisa tu proyecto de estatutos',
                'description' => 'Tu proyecto de estatutos está listo para revisión. Verifica que la información sea correcta.',
                'action_url' => "/mi-cuenta/solicitudes/{$activeSubmission->id}",
                'action_label' => 'Revisar ahora',
            ];
        }

        if ($activeSubmission && $activeSubmission->tracking_step >= 5 && $activeSubmission->tracking_step < 6) {
            $actions[] = [
                'type' => 'schedule',
                'icon' => 'calendar',
                'title' => 'Agenda tu fecha de firma',
                'description' => 'Tu constitución avanza. Coordina con el notario la fecha de firma.',
                'action_url' => "/mi-cuenta/solicitudes/{$activeSubmission->id}",
                'action_label' => 'Ver detalles',
            ];
        }

        return $actions;
    }

}
