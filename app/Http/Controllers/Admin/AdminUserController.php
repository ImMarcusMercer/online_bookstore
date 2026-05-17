<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount(['orders', 'reviews'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->string('search'));
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $role = (string) $request->string('role');

                if ($role === 'admin') {
                    $query->where(function ($subQuery) {
                        $subQuery->where('role', 'admin')
                            ->orWhere('is_admin', true);
                    });

                    return;
                }

                $query->where('role', $role)->where('is_admin', false);
            })
            ->when($request->filled('verification'), function ($query) use ($request) {
                $verification = (string) $request->string('verification');

                if ($verification === 'verified') {
                    $query->whereNotNull('email_verified_at');
                }

                if ($verification === 'unverified') {
                    $query->whereNull('email_verified_at');
                }
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'subscription_tier' => $validated['subscription_tier'],
            'is_admin' => $validated['role'] === 'admin',
            'email_verified_at' => $request->boolean('email_verified') ? Carbon::now() : null,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'subscription_tier' => $validated['subscription_tier'],
            'is_admin' => $validated['role'] === 'admin',
            'email_verified_at' => $request->boolean('email_verified') ? ($user->email_verified_at ?? Carbon::now()) : null,
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = $validated['password'];
        }

        $user->update($attributes);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    protected function validateUser(Request $request, ?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', 'string', 'min:8', 'confirmed']
            : ['required', 'string', 'min:8', 'confirmed'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => $passwordRules,
            'role' => ['required', Rule::in(['admin', 'customer'])],
            'subscription_tier' => ['required', Rule::in(['standard', 'premium'])],
        ]);
    }
}
