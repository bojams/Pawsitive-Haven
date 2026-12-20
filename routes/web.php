<?php

use App\Http\Controllers\Admin\AdoptionController;
use App\Http\Controllers\Admin\AnimalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdoptionApplicationController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MatchmakerController;
use App\Http\Controllers\Media\AnimalPhotoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/catalog')->name('home');

// Halaman publik (tanpa login).
Route::get('catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('catalog/{animal}', [CatalogController::class, 'show'])->whereUuid('animal')->name('catalog.show');
Route::get('matchmaker', MatchmakerController::class)->name('matchmaker.index');
Route::inertia('about', 'About')->name('about');
Route::get('media/photos/{photo}', [AnimalPhotoController::class, 'show'])
    ->whereUuid('photo')
    ->name('media.photos.show');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('saved', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('favorites/{animal}', [FavoriteController::class, 'toggle'])
        ->whereUuid('animal')
        ->middleware('throttle:30,1')
        ->name('favorites.toggle');
    Route::get('adoptions/{application}/certificate', [AdoptionApplicationController::class, 'certificate'])
        ->whereUuid('application')
        ->name('adoptions.certificate');

    // Adopter: pengajuan adopsi miliknya sendiri.
    Route::middleware('role:adopter')->group(function () {
        Route::get('my-adoptions', [AdoptionApplicationController::class, 'index'])->name('adoptions.index');
        Route::get('catalog/{animal}/apply', [AdoptionApplicationController::class, 'create'])->whereUuid('animal')->name('adoptions.create');
        Route::post('adoptions', [AdoptionApplicationController::class, 'store'])->name('adoptions.store')->middleware('throttle:5,1');
        Route::patch('adoptions/{application}/cancel', [AdoptionApplicationController::class, 'cancel'])->whereUuid('application')->name('adoptions.cancel');
    });

    // Admin & staff: manajemen shelter.
    Route::middleware('role:admin,staff')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('animals', AnimalController::class)->except('show')->whereUuid('animal');
        Route::get('adoptions', [AdoptionController::class, 'index'])->name('adoptions.index');
        Route::get('adoptions/{application}', [AdoptionController::class, 'show'])->whereUuid('application')->name('adoptions.show');
        Route::patch('adoptions/{application}/review', [AdoptionController::class, 'review'])->whereUuid('application')->name('adoptions.review');
        Route::get('export/animals', [ExportController::class, 'animals'])->name('export.animals')->middleware('throttle:3,1');
        Route::get('export/adoptions', [ExportController::class, 'adoptions'])->name('export.adoptions')->middleware('throttle:3,1');

        // Manajemen pengguna khusus admin.
        Route::middleware('role:admin')->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::post('users', [UserController::class, 'store'])->name('users.store')->middleware('throttle:5,1');
            Route::patch('users/{user}', [UserController::class, 'update'])->whereUuid('user')->name('users.update');
            Route::post('users/{user}/resend', [UserController::class, 'resend'])->whereUuid('user')->name('users.resend')->middleware('throttle:5,1');
        });
    });
});

require __DIR__.'/settings.php';
