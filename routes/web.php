<?php

use App\Http\Controllers\Admin\AdoptionController;
use App\Http\Controllers\Admin\AnimalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AdoptionApplicationController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

// Katalog publik (tanpa login).
Route::get('catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('catalog/{animal}', [CatalogController::class, 'show'])->name('catalog.show');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Adopter: pengajuan adopsi miliknya sendiri.
    Route::middleware('role:adopter')->group(function () {
        Route::get('my-adoptions', [AdoptionApplicationController::class, 'index'])->name('adoptions.index');
        Route::post('adoptions', [AdoptionApplicationController::class, 'store'])->name('adoptions.store');
        Route::patch('adoptions/{application}/cancel', [AdoptionApplicationController::class, 'cancel'])->name('adoptions.cancel');
    });

    // Admin & staff: manajemen shelter.
    Route::middleware('role:admin,staff')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('animals', AnimalController::class)->except('show');
        Route::get('adoptions', [AdoptionController::class, 'index'])->name('adoptions.index');
        Route::patch('adoptions/{application}/review', [AdoptionController::class, 'review'])->name('adoptions.review');
    });
});

require __DIR__.'/settings.php';
