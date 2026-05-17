<?php

namespace App\Http\Controllers;

use App\Models\TwoFactorSecret;
use App\Notifications\TwoFactorCodeNotification;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return redirect()->route('dashboard');
        }

        $secret = $user->twoFactorSecret;

        if (! $secret->otp_code || ! $secret->otp_expires_at || $secret->otp_expires_at->isPast()) {
            $this->issueCode($secret);
        }

        return view('auth.two-factor-challenge', [
            'user' => $user,
            'expiresAt' => $secret->fresh()->otp_expires_at,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $user = $request->user();
        $secret = $user?->twoFactorSecret;

        if (! $user || ! $secret || ! $secret->enabled) {
            return redirect()->route('dashboard');
        }

        $code = strtoupper(trim((string) $request->input('code')));

        $validOtp = $secret->otp_code
            && $secret->otp_expires_at
            && $secret->otp_expires_at->isFuture()
            && hash_equals((string) $secret->otp_code, $code);

        $validRecovery = $secret->consumeRecoveryCode($code);

        if (! $validOtp && ! $validRecovery) {
            AuditLogger::custom('two_factor_failed', [
                'metadata' => ['user_id' => $user->id],
            ], get_class($user), $user->id);

            return back()->withErrors([
                'code' => 'The code is invalid or expired.',
            ]);
        }

        $secret->update([
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        $request->session()->put('auth.2fa_passed', true);
        $request->session()->forget('auth.2fa_pending_user_id');

        AuditLogger::custom('two_factor_passed', [
            'new_values' => ['user_id' => $user->id],
        ], get_class($user), $user->id);

        return redirect()->intended(route('dashboard', absolute: false))
            ->with('success', 'Two-factor verification complete.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();
        $secret = $user?->twoFactorSecret;

        if (! $user || ! $secret || ! $secret->enabled) {
            return redirect()->route('dashboard');
        }

        $this->issueCode($secret);
        AuditLogger::custom('two_factor_code_resent', [
            'new_values' => ['user_id' => $user->id],
        ], get_class($user), $user->id);

        return back()->with('status', 'A new one-time code was sent to your email.');
    }

    private function issueCode(TwoFactorSecret $secret): void
    {
        $code = (string) random_int(100000, 999999);

        $secret->update([
            'otp_code' => $code,
            'otp_expires_at' => now()->addMinutes(10),
            'last_challenged_at' => now(),
        ]);

        $secret->user->notify(new TwoFactorCodeNotification($code));
    }
}
