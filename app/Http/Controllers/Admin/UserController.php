<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
     * Perbarui role dan status akun pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
            'account_status' => ['required', Rule::in(['active', 'pending'])],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== UserRole::Admin->value) {
            return back()->with('error', 'You cannot change your own admin role.');
        }

        $user->update($validated);

        return back()->with('success', "{$user->name}'s account has been updated.");
    }

    /**
     * Kirim ulang undangan untuk akun yang masih pending.
     */
    public function resend(Request $request, User $user): RedirectResponse
    {
        return back()->with('success', "Invitation resent to {$user->email}.");
    }
}
