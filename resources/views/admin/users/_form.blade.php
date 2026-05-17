@php
    $editing = isset($user);
@endphp

<div class="form-grid">
    <div class="field full">
        <label for="name">Full Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="customer" @selected(old('role', $user->role ?? 'customer') === 'customer')>Customer</option>
            <option value="admin" @selected(old('role', (isset($user) && $user->isAdmin()) ? 'admin' : ($user->role ?? 'customer')) === 'admin')>Administrator</option>
        </select>
        @error('role') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="subscription_tier">Subscription Tier</label>
        <select id="subscription_tier" name="subscription_tier" required>
            <option value="standard" @selected(old('subscription_tier', $user->subscription_tier ?? 'standard') === 'standard')>Standard</option>
            <option value="premium" @selected(old('subscription_tier', $user->subscription_tier ?? 'standard') === 'premium')>Premium</option>
        </select>
        @error('subscription_tier') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="password">{{ $editing ? 'New Password' : 'Password' }}</label>
        <input id="password" type="password" name="password" {{ $editing ? '' : 'required' }}>
        <div class="hint">{{ $editing ? 'Leave blank to keep the current password.' : 'Minimum 8 characters.' }}</div>
        @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" {{ $editing ? '' : 'required' }}>
    </div>

    <div class="field full">
        <label class="check-row">
            <input type="checkbox" name="email_verified" value="1" @checked(old('email_verified', isset($user) ? (bool) $user->email_verified_at : false))>
            <span>Mark account email as verified</span>
        </label>
    </div>
</div>
