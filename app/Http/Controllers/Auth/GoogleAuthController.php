<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! $this->isGoogleOAuthConfigured()) {
            return redirect()->route('iniciar-sesion', [
                'google_error' => 'config_missing',
            ]);
        }

        $mode = request()->string('mode')->toString();
        $mode = in_array($mode, ['login', 'register'], true) ? $mode : 'login';
        request()->session()->put('google_auth_mode', $mode);

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        if (request()->filled('error')) {
            return redirect()->route('iniciar-sesion', [
                'google_error' => 'cancelado',
            ]);
        }

        $authMode = request()->session()->pull('google_auth_mode', 'login');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $exception) {
            report($exception);

            // In local/dev environments, browser host mismatches can invalidate OAuth state.
            // Fallback to stateless only for local to keep development flow stable.
            if (app()->isLocal()) {
                try {
                    $googleUser = Socialite::driver('google')->stateless()->user();
                } catch (Throwable $fallbackException) {
                    report($fallbackException);

                    return redirect()->route('iniciar-sesion', [
                        'google_error' => 'denegado',
                    ]);
                }
            } else {
                return redirect()->route('iniciar-sesion', [
                    'google_error' => 'denegado',
                ]);
            }
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('iniciar-sesion', [
                'google_error' => 'denegado',
            ]);
        }

        $user = User::query()
            ->where('google_id', $googleUser->id)
            ->orWhere('email', $googleUser->email)
            ->first();

        if ($authMode === 'login' && ! $user) {
            return redirect()->route('iniciar-sesion', [
                'google_error' => 'no_account',
            ]);
        }

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->name ?: Str::before((string) $googleUser->email, '@'),
                'email' => (string) $googleUser->email,
                'password' => Hash::make(Str::random(40)),
                'google_id' => (string) $googleUser->id,
                'avatar' => $googleUser->avatar,
                'email_verified_at' => now(),
            ]);
        } else {
            $user->forceFill([
                'google_id' => (string) $googleUser->id,
                'avatar' => $googleUser->avatar,
            ])->save();
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        $query = [];
        if ($authMode === 'register' && $user->wasRecentlyCreated === false) {
            $query['google_notice'] = 'already_registered';
        } elseif ($authMode === 'register' && $user->wasRecentlyCreated === true) {
            $query['google_notice'] = 'registered';
        }

        return redirect()->route('iniciar-sesion', $query);
    }

    private function isGoogleOAuthConfigured(): bool
    {
        return filled(Config::get('services.google.client_id'))
            && filled(Config::get('services.google.client_secret'))
            && filled(Config::get('services.google.redirect'));
    }
}
