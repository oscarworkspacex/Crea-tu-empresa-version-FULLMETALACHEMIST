<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PasswordResetLinkRequest;
use App\Http\Requests\Auth\PasswordResetRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Envía un enlace de recuperación. Siempre responde 200 con el mismo
     * mensaje genérico para evitar enumeración de cuentas.
     */
    public function sendResetLink(PasswordResetLinkRequest $request): JsonResponse
    {
        Password::sendResetLink($request->only('email'));

        return response()->json([
            'success' => true,
            'message' => 'Si el correo existe en nuestra base, te enviamos un enlace para restablecer tu contraseña.',
        ]);
    }

    /**
     * Restablece la contraseña usando el token del correo.
     * Si tiene éxito, inicia sesión automáticamente al usuario.
     */
    public function reset(PasswordResetRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'password_set_at' => now(),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json([
                'success' => false,
                'message' => 'El enlace de recuperación es inválido o ha expirado.',
                'errors' => [
                    'email' => [__($status)],
                ],
            ], 422);
        }

        $user = User::where('email', $request->string('email'))->first();

        if ($user) {
            Auth::login($user, true);
            $request->session()->regenerate();
        }

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente.',
            'redirect' => route('mi-cuenta'),
        ]);
    }
}
