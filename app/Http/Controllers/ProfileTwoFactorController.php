<?php

namespace App\Http\Controllers;

use App\Models\TwoFactorSecret;
use App\Notifications\TwoFactorStatusNotification;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileTwoFactorController extends Controller
{
    public function enable(Request $request): RedirectResponse
    {
        $codes = TwoFactorSecret::makeRecoveryCodes();

        $request->user()->twoFactorSecret()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'enabled' => true,
                'otp_code' => null,
                'otp_expires_at' => null,
                'recovery_codes' => $codes,
                'last_challenged_at' => null,
            ]
        );

        $request->session()->put('auth.2fa_passed', true);
        $request->user()->notify(new TwoFactorStatusNotification(true));
        AuditLogger::custom('two_factor_enabled', [
            'new_values' => ['user_id' => $request->user()->id],
        ], get_class($request->user()), $request->user()->id);

        return back()
            ->with('success', 'Two-factor authentication was enabled.')
            ->with('two_factor_recovery_codes', $codes);
    }

    public function disable(Request $request): RedirectResponse
    {
        $secret = $request->user()->twoFactorSecret;

        if ($secret) {
            $secret->update([
                'enabled' => false,
                'otp_code' => null,
                'otp_expires_at' => null,
                'recovery_codes' => [],
                'last_challenged_at' => null,
            ]);
        }

        $request->session()->forget('auth.2fa_passed');
        $request->user()->notify(new TwoFactorStatusNotification(false));
        AuditLogger::custom('two_factor_disabled', [
            'old_values' => ['user_id' => $request->user()->id],
        ], get_class($request->user()), $request->user()->id);

        return back()->with('success', 'Two-factor authentication was disabled.');
    }

    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $secret = $request->user()->twoFactorSecret;

        if (! $secret || ! $secret->enabled) {
            return back()->with('error', 'Enable two-factor authentication first.');
        }

        $codes = TwoFactorSecret::makeRecoveryCodes();
        $secret->update(['recovery_codes' => $codes]);
        AuditLogger::custom('two_factor_recovery_codes_regenerated', [
            'new_values' => ['user_id' => $request->user()->id],
        ], get_class($request->user()), $request->user()->id);

        return back()
            ->with('success', 'Recovery codes were regenerated.')
            ->with('two_factor_recovery_codes', $codes);
    }
}
