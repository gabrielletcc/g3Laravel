<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\VillaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/villas', [PageController::class, 'villas'])->name('villas.index');
Route::get('/experiences', [PageController::class, 'experiences'])->name('experiences.index');

Route::get('/book-with-us', [BookingController::class, 'search'])->name('booking.search');
Route::get('/book-with-us/villas', [BookingController::class, 'villas'])->name('booking.villas');
Route::post('/book-with-us/villas', [BookingController::class, 'selectVilla'])->name('booking.select-villa');
Route::get('/book-with-us/experiences', [BookingController::class, 'experiences'])->name('booking.experiences');
Route::post('/book-with-us/experiences', [BookingController::class, 'saveExperiences'])->name('booking.save-experiences');
Route::get('/book-with-us/guest-details', [BookingController::class, 'guestDetails'])->name('booking.guest-details');
Route::post('/book-with-us/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');
Route::get('/book-with-us/confirmation/{id}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'resort.staff'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{id}', [AdminReservationController::class, 'show'])->name('reservations.show');
        Route::get('/reservations/{id}/edit', [AdminReservationController::class, 'edit'])->name('reservations.edit');
        Route::put('/reservations/{id}', [AdminReservationController::class, 'update'])->name('reservations.update');
        Route::patch('/reservations/{id}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');

        Route::middleware('resort.admin')->group(function () {
            Route::delete('/reservations/{id}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');

            Route::get('/villas', [VillaController::class, 'index'])->name('villas.index');
            Route::get('/villas/create', [VillaController::class, 'create'])->name('villas.create');
            Route::post('/villas', [VillaController::class, 'store'])->name('villas.store');
            Route::get('/villas/{id}/edit', [VillaController::class, 'edit'])->name('villas.edit');
            Route::put('/villas/{id}', [VillaController::class, 'update'])->name('villas.update');
            Route::delete('/villas/{id}', [VillaController::class, 'destroy'])->name('villas.destroy');

            Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
            Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
            Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
            Route::get('/packages/{id}/edit', [PackageController::class, 'edit'])->name('packages.edit');
            Route::put('/packages/{id}', [PackageController::class, 'update'])->name('packages.update');
            Route::delete('/packages/{id}', [PackageController::class, 'destroy'])->name('packages.destroy');

            Route::get('/experiences', [ExperienceController::class, 'index'])->name('experiences.index');
            Route::get('/experiences/create', [ExperienceController::class, 'create'])->name('experiences.create');
            Route::post('/experiences', [ExperienceController::class, 'store'])->name('experiences.store');
            Route::get('/experiences/{id}/edit', [ExperienceController::class, 'edit'])->name('experiences.edit');
            Route::put('/experiences/{id}', [ExperienceController::class, 'update'])->name('experiences.update');
            Route::delete('/experiences/{id}', [ExperienceController::class, 'destroy'])->name('experiences.destroy');
        });
    });
});
