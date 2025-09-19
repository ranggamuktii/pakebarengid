<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserSubscriptionsController;
use App\Http\Controllers\ProfileMenuController;

Route::get('/', [FrontController::class, 'index'])->name('front.index');

Route::get('/details/{product:slug}', [FrontController::class, 'details'])->name('front.details');

Route::get('/api/products', [FrontController::class, 'apiIndex'])->name('api.products');

Route::get('/check-booking', [BookingController::class, 'checkBooking'])->name('front.check_booking');
Route::post('/check-booking/details', [BookingController::class, 'checkBookingDetails'])->name('front.check_booking_details');



Route::get('/booking/payment', [BookingController::class, 'payment'])->name('front.payment');
Route::post('/booking/payment', [BookingController::class, 'paymentStore'])->name('front.payment_store');

Route::get('/booking/{product:slug}', [BookingController::class, 'booking'])->name('front.booking');
Route::post('/booking/{product:slug}', [BookingController::class, 'bookingStore'])->name('front.booking_store');

Route::get('/booking/finished/{productSubscription}', [BookingController::class, 'bookingFinished'])->name('front.booking_finished');

Route::middleware(['auth', 'verified'])->group(function () {
    // HUB satu halaman
    Route::get('/profile', [ProfileMenuController::class, 'index'])->name('profile.menu');

    // Redirect rute lama ke HUB (tab)
    Route::get('/dashboard', fn() => redirect()->route('profile.menu', ['tab' => 'dashboard']))->name('dashboard');
    Route::get('/subscriptions', fn() => redirect()->route('profile.menu', ['tab' => 'subscriptions']))->name('subscriptions.index');

    // === SETTINGS PROFILE ===
    Route::prefix('settings/profile')->name('profile.')->group(function () {
        // GET tetap redirect ke tab settings di HUB
        Route::get('/', fn() => redirect()->route('profile.menu', ['tab' => 'settings']))->name('edit');

        // INI WAJIB ADA: dipakai oleh update-profile-information-form.blade.php
        Route::patch('/', [ProfileController::class, 'update'])->name('update');

        // INI WAJIB ADA: dipakai oleh delete-user-form.blade.php
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // === UPDATE PASSWORD (opsional tapi umum dipakai) ===
    // Jika form-mu memakai route('password.update'), aktifkan salah satu di bawah sesuai controller yang kamu punya.
    // Contoh 1: kalau ada PasswordController:
    Route::put('/settings/password', [PasswordController::class, 'update'])->name('password.update');

    // Contoh 2: sementara untuk tes, pakai closure lalu ganti ke controller-mu:
    // Route::put('/settings/password', function() { dd('password.update hit'); })->name('password.update');
});

require __DIR__ . '/auth.php';
