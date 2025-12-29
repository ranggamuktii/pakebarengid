<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserSubscriptionsController;
use App\Http\Controllers\ProfileMenuController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CouponController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use App\Http\Controllers\AdminTwoFactorController;
use App\Http\Controllers\AdminSecretController;
use App\Http\Controllers\ActivityFeedController;

/*
|--------------------------------------------------------------------------
| Front Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/products', [FrontController::class, 'products'])->name('products.index');
Route::get('/details/{product:slug}', [FrontController::class, 'details'])->name('front.details');
Route::get('/faq', function () {
    return view('front.faq');
})->name('front.faq');
Route::get('/terms', function () {
    return view('front.terms');
})->name('front.terms');
Route::get('/privacy', function () {
    return view('front.privacy');
})->name('front.privacy');

Route::get('/site.webmanifest', function () {
    return response()
        ->json([
            'name' => 'Pakebareng',
            'short_name' => 'Pakebareng',
            'description' => 'Platform langganan akun premium murah seperti Netflix, Spotify, YouTube Premium dengan sistem akun sharing aman dan terpercaya',
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#22c55e',
            'orientation' => 'portrait-primary',
            'icons' => [
                [
                    'src' => asset('assets/images/logos/square-logo.webp'),
                    'sizes' => '512x512',
                    'type' => 'image/webp',
                    'purpose' => 'any maskable',
                ],
            ],
            'categories' => ['shopping', 'lifestyle', 'entertainment'],
            'lang' => 'id-ID',
            'dir' => 'ltr',
        ], 200, ['Content-Type' => 'application/manifest+json']);
});

// Dynamic Sitemap for SEO
Route::get('/sitemap.xml', [FrontController::class, 'sitemap'])->name('sitemap');

Route::get('/api/products', [FrontController::class, 'apiIndex'])->name('api.products');

// Activity Feed Routes - Disabled
// Route::get('/api/activity-feed/order-today', [ActivityFeedController::class, 'names']);
// Route::get('/api/activity-feed/new-order', [ActivityFeedController::class, 'next']);
// Route::get('/api/activity-feed/stream', [ActivityFeedController::class, 'stream']);
// Route::get('/api/activity-feed/longpoll', [ActivityFeedController::class, 'longpoll']);
// Route::post('/api/activity-feed/broadcast', [ActivityFeedController::class, 'broadcast']);
// Route::get('/api/customer-activity/batch', [ActivityFeedController::class, 'batch']);
// Route::get('/api/orders/recent', [ActivityFeedController::class, 'recentOrders']);

// Route::middleware('api')->prefix('orders')->group(function () {
//     Route::get('recent', [ActivityFeedController::class, 'recentOrders']);
// });

/*
|--------------------------------------------------------------------------
| OAuth & Payment Gateway (Midtrans)
|--------------------------------------------------------------------------
*/

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])
    ->middleware('guest')
    ->name('oauth.google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('oauth.google.callback');

Route::post('/midtrans/notify', [\App\Http\Controllers\MidtransController::class, 'notify'])
    ->name('midtrans.notify')
    ->withoutMiddleware([VerifyCsrfToken::class]);

Route::get('/midtrans/finish', [\App\Http\Controllers\MidtransController::class, 'finish'])
    ->name('midtrans.finish');

Route::get('/midtrans/unfinish', [\App\Http\Controllers\MidtransController::class, 'unfinish'])
    ->name('midtrans.unfinish');

Route::get('/midtrans/error', [\App\Http\Controllers\MidtransController::class, 'error'])
    ->name('midtrans.error');

/*
|--------------------------------------------------------------------------
| User Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileMenuController::class, 'index'])->name('profile.menu');

    Route::get(
        '/dashboard',
        fn() => redirect()->route('profile.menu', ['tab' => 'dashboard'])
    )->name('dashboard');

    Route::get(
        '/subscriptions',
        fn() => redirect()->route('profile.menu', ['tab' => 'subscriptions'])
    )->name('subscriptions.index');

    Route::prefix('settings/profile')->name('profile.')->group(function () {
        Route::get(
            '/',
            fn() => redirect()->route('profile.menu', ['tab' => 'settings'])
        )->name('edit');

        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    Route::put('/settings/password', [PasswordController::class, 'update'])
        ->name('profile.password.update');

    Route::post('/booking/{product:slug}/prepare', [BookingController::class, 'prepare'])
        ->name('front.booking.prepare');

    Route::get('/booking/payment/{productSubscription}', [BookingController::class, 'payment'])
        ->name('front.booking.payment')
        ->middleware('can:view,productSubscription');

    Route::get('/booking/{product:slug}', [BookingController::class, 'booking'])
        ->name('front.booking');

    Route::post('/booking/{product:slug}', [BookingController::class, 'bookingStore'])
        ->name('front.booking_store');

    Route::get('/check-booking', [BookingController::class, 'checkBooking'])
        ->name('front.check_booking');

    Route::post('/check-booking/details', [BookingController::class, 'checkBookingDetails'])
        ->name('front.check_booking_details');

    // API endpoint untuk polling payment status
    Route::post('/api/check-payment-status', [BookingController::class, 'checkPaymentStatusApi'])
        ->name('api.check_payment_status');

    Route::get('/booking/finished/{productSubscription}', [BookingController::class, 'bookingFinished'])
        ->name('front.booking_finished')
        ->middleware('can:view,productSubscription');

    Route::get('/check-booking/auto', [BookingController::class, 'checkBookingAuto'])
        ->name('front.check_booking_auto')
        ->middleware('signed');

    Route::post('/coupons/validate', [CouponController::class, 'validateAndPrice'])
        ->name('coupons.validate');

    Route::get('/midtrans/status/{productSubscription}', [\App\Http\Controllers\MidtransController::class, 'status'])
        ->name('midtrans.status')
        ->middleware('can:view,productSubscription');
});

/*
|--------------------------------------------------------------------------
| Serve Public Storage Files (with CORS)
|--------------------------------------------------------------------------
|
| Ini akan melayani file dari storage/app/public melalui URL:
|   https://pakebareng.id/storage/{path}
|
| Dipakai juga oleh Filament (disk "public") dan frontend:
|   - FileUpload disk('public')->directory('products')
|   - asset('storage/'.$product->thumbnail)
|
*/

Route::get('storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);

    if (! File::exists($fullPath)) {
        abort(404);
    }

    $mimeType = File::mimeType($fullPath);

    return Response::file($fullPath, [
        'Content-Type'              => $mimeType,
        // CORS: izinkan file ini di-load dari origin lain (misal subdomain admin)
        'Access-Control-Allow-Origin' => '*',
    ]);
})->where('path', '.*');

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Helper Routes (after auth)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/token', [AdminSecretController::class, 'show'])
        ->name('admin.secret.show');

    Route::post('/admin/token', [AdminSecretController::class, 'store'])
        ->name('admin.secret.store');

    Route::get('/admin/2fa', [AdminTwoFactorController::class, 'show'])
        ->name('admin.2fa.show');

    Route::post('/admin/2fa/send', [AdminTwoFactorController::class, 'send'])
        ->name('admin.2fa.send');

    Route::post('/admin/2fa/verify', [AdminTwoFactorController::class, 'verify'])
        ->name('admin.2fa.verify');
});
