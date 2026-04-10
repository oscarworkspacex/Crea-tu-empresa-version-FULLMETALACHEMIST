<?php

namespace App\Http\Requests;

use App\Models\IntakeSubmission;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMySubmissionProjectNameRequest extends FormRequest
{
    public function authorize(): bool
    {
        $submission = $this->route('submission');

        if (! $submission instanceof IntakeSubmission || $this->user() === null) {
            return false;
        }

        return (int) $submission->user_id === (int) $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'project_name' => ['nullable', 'string', 'max:120'],
        ];
    }
}
