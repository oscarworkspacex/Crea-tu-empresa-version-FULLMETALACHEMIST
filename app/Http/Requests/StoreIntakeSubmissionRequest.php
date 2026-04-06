<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreIntakeSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'form_data' => ['required', 'array'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $data = $this->input('form_data');
            if (! is_array($data)) {
                return;
            }
            try {
                $encoded = json_encode($data, JSON_THROW_ON_ERROR);
            } catch (\JsonException) {
                $validator->errors()->add('form_data', 'Los datos del formulario no son válidos.');

                return;
            }
            if (strlen($encoded) > 500_000) {
                $validator->errors()->add('form_data', 'El formulario excede el tamaño máximo permitido.');

                return;
            }

            $proyecto = $data['proyectoNombre'] ?? null;
            if ($proyecto !== null && $proyecto !== '') {
                if (! is_string($proyecto)) {
                    $validator->errors()->add('form_data.proyectoNombre', 'El nombre del proyecto no es válido.');
                } elseif (mb_strlen($proyecto) > 120) {
                    $validator->errors()->add('form_data.proyectoNombre', 'El nombre del proyecto no puede superar 120 caracteres.');
                }
            }
        });
    }
}
