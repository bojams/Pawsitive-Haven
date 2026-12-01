<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ShelterInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Daftar pengguna shelter beserta role dan status akunnya.
     */
    public function index(Request $request): Response
    {
        $users = User::query()
            ->when($request->input('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($request->input('role'), fn ($query, $role) => $query->where('role', $role))
            ->when($request->input('status'), fn ($query, $status) => $query->where('account_status', $status))
            ->orderBy('created_at')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'status']),
            'roleOptions' => collect(UserRole::cases())->map(fn ($r) => ['value' => $r->value, 'label' => $r->label()]),
        ]);
    }

    /**
     * Buat akun staf baru dengan status pending dan kirim undangannya.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([UserRole::Staff->value])],
        ]);

        $user = new User;
        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Str::random(48),
            'role' => UserRole::from($validated['role']),
            'account_status' => 'pending',
            'email_verified_at' => now(),
        ])->save();

        $this->sendInvitation($user);

        return back()->with('success', "Invitation sent to {$user->email}.");
    }

    /**
     * Perbarui role dan status akun pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
            'account_status' => ['required', Rule::in(['active', 'pending'])],
        ]);

        if ($user->id === $request->user()->id && (
            $validated['role'] !== $user->role?->value
            || $validated['account_status'] !== $user->account_status
        )) {
            return back()->with('error', 'You cannot change your own role or account status.');
        }

        $user->forceFill($validated)->save();

        return back()->with('success', "{$user->name}'s account has been updated.");
    }

    /**
     * Kirim ulang undangan untuk akun yang masih pending.
     */
    public function resend(Request $request, User $user): RedirectResponse
    {
        if ($user->account_status !== 'pending') {
            return back()->with('error', 'Only accounts with a pending status can be invited again.');
        }

        $this->sendInvitation($user);

        return back()->with('success', "Invitation resent to {$user->email}.");
    }

    /**
     * Kirim tautan pembuatan kata sandi agar akun pending bisa dipakai.
     */
    private function sendInvitation(User $user): void
    {
        $token = Password::broker()->createToken($user);
        $setupUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        $user->notify(new ShelterInvitation(
            $user->role?->label() ?? 'Shelter user',
            $setupUrl,
        ));
    }
}
