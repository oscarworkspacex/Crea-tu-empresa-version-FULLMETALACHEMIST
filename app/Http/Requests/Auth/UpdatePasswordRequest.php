<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $requiresCurrentPassword = (bool) $this->user()?->hasUsablePassword();

        return [
            'current_password' => [
                Rule::when($requiresCurrentPassword, ['required', 'string', 'current_password']),
                Rule::when(! $requiresCurrentPassword, ['nullable']),
            ],
            'password' => [
                'required',
                'confirmed',
                Password::defaults()->min(8)->mixedCase()->numbers(),
                Rule::when($requiresCurrentPassword, ['different:current_password']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Debes ingresar tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.required' => 'La nueva contraseña es obligatoria.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.mixed' => 'La contraseña debe contener mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe incluir al menos un número.',
            'password.different' => 'La nueva contraseña debe ser diferente a la actual.',
        ];
    }
}
