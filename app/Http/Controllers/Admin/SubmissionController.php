<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendSubmissionEmailRequest;
use App\Mail\IntakeSubmissionMail;
use App\Models\IntakeSubmission;
use App\Models\SubmissionTrackingLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SubmissionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $query = IntakeSubmission::with('user:id,name,email', 'reviewer:id,name');

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->query('payment_status'));
        }

        if ($request->filled('review_status')) {
            $query->where('review_status', $request->query('review_status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $submissions = $query->latest('submitted_at')
            ->paginate(20)
            ->through(fn ($s) => [
                'id' => $s->id,
                'client_name' => $s->user?->name ?? 'N/A',
                'client_email' => $s->user?->email ?? 'N/A',
                'company_names' => $s->getCompanyNames(),
                'society_type' => $s->form_data['tipoSociedad'] ?? 'N/A',
                'payment_status' => $s->payment_status,
                'review_status' => $s->review_status,
                'tracking_step' => $s->tracking_step,
                'reviewer_name' => $s->reviewer?->name,
                'admin_notes' => $s->admin_notes,
                'submitted_at' => $s->submitted_at?->format('d/m/Y H:i'),
                'created_at' => $s->created_at->format('d/m/Y H:i'),
            ]);

        return response()->json($submissions);
    }

    public function show(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $submission->load('user:id,name,email,created_at', 'reviewer:id,name');

        return response()->json([
            'id' => $submission->id,
            'client' => [
                'id' => $submission->user?->id,
                'name' => $submission->user?->name ?? 'N/A',
                'email' => $submission->user?->email ?? 'N/A',
                'registered_at' => $submission->user?->created_at?->format('d/m/Y'),
            ],
            'form_data' => $submission->form_data,
            'payment_status' => $submission->payment_status,
            'review_status' => $submission->review_status,
            'tracking_step' => $submission->tracking_step,
            'tracking_steps' => IntakeSubmission::TRACKING_STEPS,
            'reviewer_name' => $submission->reviewer?->name,
            'admin_notes' => $submission->admin_notes,
            'submitted_at' => $submission->submitted_at?->format('d/m/Y H:i'),
            'created_at' => $submission->created_at->format('d/m/Y H:i'),
            'updated_at' => $submission->updated_at->format('d/m/Y H:i'),
        ]);
    }

    public function update(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_status' => ['sometimes', 'in:pending,paid'],
            'review_status' => ['sometimes', 'in:pending,in_review,completed'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ]);

        if (isset($validated['review_status']) && $validated['review_status'] === 'in_review' && ! $submission->reviewer_id) {
            $validated['reviewer_id'] = $user->id;
        }

        $submission->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Formulario actualizado correctamente.',
        ]);
    }

    public function destroy(Request $request, IntakeSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403);
        }

        $submission->delete();

        return response()->json([
            'success' => true,
            'message' => 'Formulario eliminado correctamente.',
        ]);
    }

    public function sendEmail(SendSubmissionEmailRequest $request, IntakeSubmission $submission): JsonResponse
    {
        $submission->load('user:id,name,email');

        $recipients = $request->validated('recipients');
        $extraMessage = $request->validated('extra_message');

        Mail::to($recipients)
            ->send(new IntakeSubmissionMail($submission, $extraMessage));

        SubmissionTrackingLog::create([
            'intake_submission_id' => $submission->id,
            'step' => $submission->tracking_step,
            'action' => 'correo enviado',
            'note' => 'Enviado a: '.implode(', ', $recipients),
            'changed_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Correo enviado correctamente a '.count($recipients).' destinatario(s).',
        ]);
    }
}
