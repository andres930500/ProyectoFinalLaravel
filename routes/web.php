<?php

use Illuminate\Foundation\Application;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\SpaceController as AdminSpaceController;
use App\Http\Controllers\PublicSpaceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/espacios', [PublicSpaceController::class, 'index'])->name('spaces.index');
Route::get('/espacios/{space}', [PublicSpaceController::class, 'show'])->name('spaces.show');
Route::get('/espacios/{space}/reservas/crear', [PublicSpaceController::class, 'createReservation'])->name('spaces.reservations.create');
Route::post('/espacios/{space}/reservas', [PublicSpaceController::class, 'storeReservation'])->name('spaces.reservations.store');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::resource('espacios', AdminSpaceController::class)
            ->parameters(['espacios' => 'space'])
            ->names('spaces');
        Route::get('reservas', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::patch('reservas/{reservation}/estado', [AdminReservationController::class, 'updateStatus'])->name('reservations.update-status');
    });
});
