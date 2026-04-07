<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleOAuthStateCodec;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function __construct(
        private readonly GoogleOAuthStateCodec $googleOAuthStateCodec
    ) {}

    public function redirect(Request $request): RedirectResponse
    {
        if (! $this->isGoogleOAuthConfigured()) {
            return redirect('/?google_error=config_missing');
        }

        $mode = $request->string('mode')->toString();
        $mode = in_array($mode, ['login', 'register'], true) ? $mode : 'login';
        $oauthState = $this->googleOAuthStateCodec->encodeAuthMode($mode);
        $callbackUrl = $this->resolvedCallbackUrl();

        return Socialite::driver('google')
            ->stateless()
            ->redirectUrl($callbackUrl)
            ->with(['state' => $oauthState, 'prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect('/?google_error=cancelado');
        }

        $authMode = $this->googleOAuthStateCodec->decodeAuthMode(
            $request->string('state')->toString()
        );
        $callbackUrl = $this->resolvedCallbackUrl();

        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->redirectUrl($callbackUrl)
                ->user();
        } catch (Throwable $exception) {
            report($exception);

            $message = $exception->getMessage();
            if (str_contains($message, 'cURL error 60')
                || str_contains($message, 'SSL certificate problem')) {
                return redirect('/?google_error=ssl_local');
            }

            return redirect('/?google_error=denegado');
        }

        $user = User::query()
            ->where('google_id', $googleUser->id)
            ->orWhere('email', $googleUser->email)
            ->first();

        if ($authMode === 'login' && ! $user) {
            return redirect('/?google_error=no_account');
        }

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->name ?: Str::before((string) $googleUser->email, '@'),
                'email' => (string) $googleUser->email,
                'password' => Hash::make(Str::random(40)),
                'google_id' => (string) $googleUser->id,
                'avatar' => $googleUser->avatar,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        } else {
            $user->forceFill([
                'google_id' => (string) $googleUser->id,
                'avatar' => $googleUser->avatar,
            ])->save();
        }

        $this->ensureClientRole($user);

        Auth::login($user, true);
        $request->session()->regenerate();

        $query = [];
        if ($authMode === 'register' && $user->wasRecentlyCreated === false) {
            $query['google_notice'] = 'already_registered';
        } elseif ($authMode === 'register' && $user->wasRecentlyCreated === true) {
            $query['google_notice'] = 'registered';
        }

        return redirect()->route('mi-cuenta', $query);
    }

    private function isGoogleOAuthConfigured(): bool
    {
        return filled(Config::get('services.google.client_id'))
            && filled(Config::get('services.google.client_secret'));
    }

    /**
     * Always use the explicitly configured redirect URI so it matches the
     * Google Cloud Console entry regardless of how the user accesses the app
     * (localhost vs 127.0.0.1, http vs https, custom domain, etc.).
     */
    private function resolvedCallbackUrl(): string
    {
        $configured = Config::get('services.google.redirect', '');

        if ($configured !== '' && str_starts_with($configured, 'http')) {
            return $configured;
        }

        return rtrim((string) Config::get('app.url'), '/').'/auth/google/callback';
    }

    /**
     * Las cuentas de cliente deben tener el rol Spatie "user" para el panel (stats y filtros).
     * No modifica administradores ni revisores.
     */
    private function ensureClientRole(User $user): void
    {
        if ($user->hasAnyRole(['admin', 'reviewer'])) {
            return;
        }

        if (! $user->hasRole('user')) {
            $user->assignRole('user');
        }
    }
}
