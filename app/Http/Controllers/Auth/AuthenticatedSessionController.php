<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        session(['auth_form' => 'login']);
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $user = User::where('email', $request->string('email')->toString())->first();

        if (! $user || ! Hash::check((string) $request->input('password'), $user->password)) {
            RateLimiter::hit($request->throttleKey());

            AuditLogger::custom('login_failed', [
                'metadata' => ['attempted_email' => $request->input('email')],
            ]);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email or password.')
                ->with('auth_form', 'login');
        }

        RateLimiter::clear($request->throttleKey());

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $request->session()->forget([
            'auth.2fa_passed',
            'auth.2fa_pending_user_id',
        ]);

        AuditLogger::custom('login_success', [
            'new_values' => ['user_id' => $user->id],
        ], User::class, $user->id);

        if ($user->hasTwoFactorEnabled()) {
            $secret = $user->twoFactorSecret;
            $code = (string) random_int(100000, 999999);

            $secret->update([
                'otp_code' => $code,
                'otp_expires_at' => now()->addMinutes(10),
                'last_challenged_at' => now(),
            ]);

            $user->notify(new TwoFactorCodeNotification($code));

            $request->session()->put([
                'auth.2fa_passed' => false,
                'auth.2fa_pending_user_id' => $user->id,
            ]);

            return redirect()->route('two-factor.challenge')
                ->with('status', 'A one-time code was sent to your email.');
        }

        $request->session()->put('auth.2fa_passed', true);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        AuditLogger::custom('logout', [
            'old_values' => ['user_id' => $request->user()?->id],
        ], User::class, $request->user()?->id);

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
