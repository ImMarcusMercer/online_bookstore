<?php

namespace App\Http\Controllers;

use App\Models\TwoFactorSecret;
use App\Notifications\TwoFactorStatusNotification;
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

        return back()
            ->with('success', 'Recovery codes were regenerated.')
            ->with('two_factor_recovery_codes', $codes);
    }
}
