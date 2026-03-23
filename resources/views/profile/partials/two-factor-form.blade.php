<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Two-Factor Authentication</h2>
        <p class="mt-1 text-sm text-gray-600">Protect your account with an email-based one-time password and backup recovery codes.</p>
    </header>

    <div class="mt-6 space-y-4">
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
            <div class="font-semibold text-gray-900">Status: {{ $user->hasTwoFactorEnabled() ? 'Enabled' : 'Disabled' }}</div>
            <p class="mt-1 text-sm text-gray-600">Backup recovery codes can be used if you cannot access your OTP email.</p>
        </div>

        @if (session('two_factor_recovery_codes'))
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                <div class="font-semibold text-amber-900">Save these new recovery codes now</div>
                <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach (session('two_factor_recovery_codes') as $code)
                        <div class="rounded bg-white px-3 py-2 font-mono text-sm text-gray-800">{{ $code }}</div>
                    @endforeach
                </div>
            </div>
        @elseif ($user->twoFactorSecret?->enabled && filled($user->twoFactorSecret?->recovery_codes))
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="font-semibold text-gray-900">Current recovery codes</div>
                <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ($user->twoFactorSecret->recovery_codes as $code)
                        <div class="rounded bg-gray-50 px-3 py-2 font-mono text-sm text-gray-800">{{ $code }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex flex-wrap gap-3">
            @if (! $user->hasTwoFactorEnabled())
                <form method="POST" action="{{ route('profile.two-factor.enable') }}">
                    @csrf
                    <x-primary-button>{{ __('Enable 2FA') }}</x-primary-button>
                </form>
            @else
                <form method="POST" action="{{ route('profile.two-factor.recovery-codes') }}">
                    @csrf
                    <x-secondary-button>{{ __('Regenerate Recovery Codes') }}</x-secondary-button>
                </form>
                <form method="POST" action="{{ route('profile.two-factor.disable') }}">
                    @csrf
                    <x-danger-button>{{ __('Disable 2FA') }}</x-danger-button>
                </form>
            @endif
        </div>
    </div>
</section>
