<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendSubmissionEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'reviewer']) ?? false;
    }

    public function rules(): array
    {
        return [
            'recipients' => ['required', 'array', 'min:1'],
            'recipients.*' => ['required', 'email', 'max:255'],
            'extra_message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'recipients.required' => 'Debes seleccionar al menos un destinatario.',
            'recipients.min' => 'Debes seleccionar al menos un destinatario.',
            'recipients.*.email' => 'Uno de los correos ingresados no es válido.',
        ];
    }
}
