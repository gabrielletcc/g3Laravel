<?php

// Routes: guest site, accounts, then admin (/admin).
// Middleware: role:... (EnsureUserHasRole), password.changed (EnsurePasswordIsChanged).

use App\Http\Controllers\Admin\AccommodationController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\ReservationStatusController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\CustomerLoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\StaffLoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Customer\ReservationController as CustomerReservationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PaymentController;


// Payments (Xendit). Webhook skips CSRF, see bootstrap/app.php
Route::get('/payment/start/{id}', [PaymentController::class, 'start'])->name('payment.start');
Route::post('/webhooks/xendit', [PaymentController::class, 'webhook'])->name('webhooks.xendit');
Route::get('/payment/complete/{id}', [PaymentController::class, 'complete'])->name('payment.complete');

// "Continue with Google"
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// Guest site pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/villas', [PageController::class, 'villas'])->name('villas.index');
Route::get('/experiences', [PageController::class, 'experiences'])->name('experiences.index');

// Booking flow
Route::get('/book-with-us', [BookingController::class, 'search'])->name('booking.search');
Route::get('/book-with-us/villas', [BookingController::class, 'villas'])->name('booking.villas');
Route::post('/book-with-us/villas', [BookingController::class, 'selectVilla'])->name('booking.select-villa');
Route::get('/book-with-us/experiences', [BookingController::class, 'experiences'])->name('booking.experiences');
Route::post('/book-with-us/experiences', [BookingController::class, 'saveExperiences'])->name('booking.save-experiences');
Route::get('/book-with-us/sign-in', [BookingController::class, 'signIn'])->name('booking.sign-in');
Route::get('/book-with-us/guest-details', [BookingController::class, 'guestDetails'])->name('booking.guest-details');
Route::post('/book-with-us/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');
Route::get('/book-with-us/confirmation/{id}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

// Accounts: sign in, create account, passwords

Route::middleware('guest')->group(function () {
    Route::view('/sign-in', 'customer.auth.sign-in')->name('login');
    Route::post('/sign-in', [CustomerLoginController::class, 'store'])->middleware('throttle:10,1')->name('login.attempt');

    Route::view('/create-account', 'customer.auth.create-account')->name('register');
    Route::post('/create-account', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');

    // Forgot password (keep the name password.reset, Laravel uses it)
    Route::view('/forgot-password', 'customer.auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/sign-out', [CustomerLoginController::class, 'destroy'])->name('logout');

    // Change temp password
    Route::get('/account/password', [ChangePasswordController::class, 'edit'])->name('password.change');
    Route::put('/account/password', [ChangePasswordController::class, 'update'])->name('password.change.update');
});

// My reservations (signed in customers only)

Route::middleware(['auth', 'role:customer', 'password.changed'])
    ->prefix('my-reservations')
    ->name('account.reservations.')
    ->controller(CustomerReservationController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{reservation}', 'show')->name('show');
        Route::patch('/{reservation}/cancel', 'cancel')->name('cancel');
    });

// Admin side. Admins and employees, except Users and Logs which are admin only.

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [StaffLoginController::class, 'create'])->name('login');
        Route::post('/login', [StaffLoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    });

    Route::middleware(['auth', 'role:admin,employee', 'password.changed'])->group(function () {
        Route::post('/logout', [StaffLoginController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        // Reservations
        Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations');
        Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservations/availability', [ReservationController::class, 'availability'])->name('reservations.availability');

        Route::controller(ReservationStatusController::class)
            ->prefix('/reservations/{reservation}')
            ->name('reservations.')
            ->group(function () {
                Route::patch('/approve', 'approve')->name('approve');
                Route::patch('/undo-approval', 'undoApproval')->name('undo-approval');
                Route::patch('/decline', 'decline')->name('decline');
                Route::patch('/check-in', 'checkIn')->name('check-in');
                Route::patch('/check-out', 'checkOut')->name('check-out');
            });

        // Accommodations, amenities, packages
        Route::get('/accommodations', [AccommodationController::class, 'index'])->name('accommodations');
        Route::patch('/accommodations/{accommodation}/maintenance', [AccommodationController::class, 'maintenance'])->name('accommodations.maintenance');
        Route::resource('accommodations', AccommodationController::class)->only(['store', 'update', 'destroy']);

        Route::get('/amenities', [AmenityController::class, 'index'])->name('amenities');
        Route::resource('amenities', AmenityController::class)->only(['store', 'update', 'destroy']);

        Route::get('/packages', [PackageController::class, 'index'])->name('packages');
        Route::resource('packages', PackageController::class)->only(['store', 'update', 'destroy']);

        // Admin only
        Route::middleware('role:admin')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users');
            Route::resource('users', UserController::class)->only(['store', 'update']);
            Route::post('/users/{user}/reset-password', [UserPasswordController::class, 'store'])->name('users.reset-password');

            Route::get('/logs', [LogController::class, 'index'])->name('logs');
            Route::get('/logs/export', [LogController::class, 'export'])->name('logs.export');
        });
    });
});
