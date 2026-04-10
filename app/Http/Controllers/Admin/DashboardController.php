<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IntakeSubmission;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $totalClients = User::role('user')->count();
        $totalReviewers = User::role('reviewer')->count();
        $totalSubmissions = IntakeSubmission::count();
        $paidSubmissions = IntakeSubmission::where('payment_status', 'paid')->count();
        $pendingPayment = IntakeSubmission::where('payment_status', 'pending')->count();
        $pendingReview = IntakeSubmission::where('review_status', 'pending')->count();
        $inReview = IntakeSubmission::where('review_status', 'in_review')->count();
        $completed = IntakeSubmission::where('review_status', 'completed')->count();

        $recentSubmissions = IntakeSubmission::query()
            ->with('user:id,name,email')
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'client_name' => $s->user?->name ?? 'N/A',
                'client_email' => $s->user?->email ?? 'N/A',
                'payment_status' => $s->payment_status,
                'review_status' => $s->review_status,
                'submitted_at' => $s->submitted_at?->format('d/m/Y H:i'),
            ])
            ->values()
            ->all();

        return response()->json([
            'stats' => [
                'total_clients' => $totalClients,
                'total_reviewers' => $totalReviewers,
                'total_submissions' => $totalSubmissions,
                'paid_submissions' => $paidSubmissions,
                'pending_payment' => $pendingPayment,
                'pending_review' => $pendingReview,
                'in_review' => $inReview,
                'completed' => $completed,
            ],
            'recent_submissions' => $recentSubmissions,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
