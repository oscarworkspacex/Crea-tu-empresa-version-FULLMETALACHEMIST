<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class UserPasswordController extends Controller
{
    /**
     * Permite al usuario configurar o cambiar su contraseña desde su perfil.
     * Si ya tenía una contraseña (password_set_at != null) se exige la actual;
     * si solo entró por Google, solo debe proporcionar la nueva contraseña.
     */
    public function update(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $isFirstTime = ! $user->hasUsablePassword();

        $user->forceFill([
            'password' => $request->string('password')->toString(),
            'password_set_at' => now(),
            'remember_token' => Str::random(60),
        ])->save();

        return response()->json([
            'success' => true,
            'message' => $isFirstTime
                ? 'Contraseña configurada correctamente. Ya puedes iniciar sesión con tu correo y contraseña.'
                : 'Contraseña actualizada correctamente.',
            'has_password' => true,
        ]);
    }
}
