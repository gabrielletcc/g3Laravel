<?php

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
