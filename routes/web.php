<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserSubscriptionsController;
use App\Http\Controllers\ProfileMenuController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\MidtransController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

Route::get('/', [FrontController::class, 'index'])->name('front.index');

Route::get('/details/{product:slug}', [FrontController::class, 'details'])->name('front.details');

Route::get('/api/products', [FrontController::class, 'apiIndex'])->name('api.products');

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])
    ->name('oauth.google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('oauth.google.callback');

Route::post('/midtrans/notify', [MidtransController::class, 'notify'])
    ->name('midtrans.notify')
    ->withoutMiddleware([VerifyCsrfToken::class]); // ← penting untuk Laravel 11

Route::get('/midtrans/finish', [MidtransController::class, 'finish'])->name('midtrans.finish');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileMenuController::class, 'index'])->name('profile.menu');

    Route::get('/dashboard', fn() => redirect()->route('profile.menu', ['tab' => 'dashboard']))->name('dashboard');
    Route::get('/subscriptions', fn() => redirect()->route('profile.menu', ['tab' => 'subscriptions']))->name('subscriptions.index');

    Route::prefix('settings/profile')->name('profile.')->group(function () {
        Route::get('/', fn() => redirect()->route('profile.menu', ['tab' => 'settings']))->name('edit');

        Route::patch('/', [ProfileController::class, 'update'])->name('update');

        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    Route::put('/settings/password', [PasswordController::class, 'update'])->name('password.update');

    // Route::get('/booking/payment', [BookingController::class, 'payment'])->name('front.payment');
    // Route::post('/booking/payment', [BookingController::class, 'paymentStore'])->name('front.payment_store');

    Route::get('/booking/{product:slug}', [BookingController::class, 'booking'])->name('front.booking');
    Route::post('/booking/{product:slug}', [BookingController::class, 'bookingStore'])->name('front.booking_store');

    Route::get('/check-booking', [BookingController::class, 'checkBooking'])->name('front.check_booking');
    Route::post('/check-booking/details', [BookingController::class, 'checkBookingDetails'])->name('front.check_booking_details');

    Route::get('/booking/finished/{productSubscription}', [BookingController::class, 'bookingFinished'])
        ->name('front.booking_finished')
        ->middleware('can:view,productSubscription');

    Route::get('/check-booking/auto', [BookingController::class, 'checkBookingAuto'])
        ->name('front.check_booking_auto')
        ->middleware('signed');

    Route::post('/coupons/validate', [CouponController::class, 'validateAndPrice'])
        ->name('coupons.validate');

    // if (config('services.fonnte.enabled')) {
    //     Route::get('/check-booking/auto', [BookingController::class, 'checkBookingAuto'])
    //         ->name('front.check_booking_auto')
    //         ->middleware('signed');
    // }
});

require __DIR__ . '/auth.php';
