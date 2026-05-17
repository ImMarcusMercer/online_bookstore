<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        session(['auth_form' => 'register']);
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'confirmed', 'min:6'],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'customer',
                'subscription_tier' => 'standard',
                'is_admin' => false,
            ]);

            event(new Registered($user));
            AuditLogger::custom('registered', ['new_values' => ['user_id' => $user->id]], User::class, $user->id);

            return redirect()
                ->route('login')
                ->with('success', 'Account created. Check your email to verify your account before placing orders or writing reviews.')
                ->with('auth_form', 'login');
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('auth_form', 'register');
        }
    }
}
