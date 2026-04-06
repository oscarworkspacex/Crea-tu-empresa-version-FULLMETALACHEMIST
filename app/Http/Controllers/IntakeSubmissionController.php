<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIntakeSubmissionRequest;
use App\Models\IntakeSubmission;
use Illuminate\Http\JsonResponse;

class IntakeSubmissionController extends Controller
{
    public function store(StoreIntakeSubmissionRequest $request): JsonResponse
    {
        $submission = IntakeSubmission::create([
            'user_id' => $request->user()->id,
            'form_data' => $request->validated('form_data'),
            'payment_status' => 'pending',
            'review_status' => 'pending',
            'tracking_step' => 1,
            'submitted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Formulario enviado correctamente.',
            'id' => $submission->id,
        ], 201);
    }
}
