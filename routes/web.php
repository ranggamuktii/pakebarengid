<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserSubscriptionsController;
use App\Http\Controllers\ProfileMenuController;

Route::get('/', [FrontController::class, 'index'])->name('front.index');

Route::get('/details/{product:slug}', [FrontController::class, 'details'])->name('front.details');

Route::get('/check-booking', [BookingController::class, 'checkBooking'])->name('front.check_booking');
Route::post('/check-booking/details', [BookingController::class, 'checkBookingDetails'])->name('front.check_booking_details');

Route::get('/booking/payment', [BookingController::class, 'payment'])->name('front.payment');
Route::post('/booking/payment', [BookingController::class, 'paymentStore'])->name('front.payment_store');

Route::get('/booking/{product:slug}', [BookingController::class, 'booking'])->name('front.booking');
Route::post('/booking/{product:slug}', [BookingController::class, 'bookingStore'])->name('front.booking_store');

Route::get('/booking/finished/{productSubscription}', [BookingController::class, 'bookingFinished'])->name('front.booking_finished');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileMenuController::class, 'index'])->name('profile.menu');

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/subscriptions', [UserSubscriptionsController::class, 'index'])->name('subscriptions.index');

    Route::prefix('settings/profile')->name('profile.')->group(function () {
        Route::get('/',   [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__ . '/auth.php';
