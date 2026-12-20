<?php

use App\Http\Controllers\Settings\AccountController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Models\User;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('settings/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('settings/account', [AccountController::class, 'update'])->name('account.update');

    Route::patch('settings/theme', function (Request $request) {
        $validated = $request->validate([
            'theme' => ['nullable', Rule::in(['light', 'dark', 'system'])],
        ]);

        $rawTheme = $validated['theme'] ?? null;
        $theme = in_array($rawTheme, ['light', 'dark'], true) ? $rawTheme : null;

        $user = $request->user();
        if (! $user instanceof User) {
            abort(401);
        }

        $user->forceFill([
            'theme' => $theme,
        ])->save();

        if ($request->expectsJson()) {
            // Return fresh user so frontend can sync
            return response()->json(['ok' => true, 'theme' => $user->theme]);
        }

        return back();
    })->name('theme.update');
});

// Verifikasi email sengaja dimatikan (config/fortify.php), jadi middleware
// "verified" tidak dipakai di sini agar tidak memberi kesan palsu.
Route::middleware('auth')->group(function () {
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/security', [SecurityController::class, 'edit'])
        ->middleware(RequirePassword::class)
        ->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    Route::inertia('settings/appearance', 'settings/Appearance')->name('appearance.edit');
});

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
