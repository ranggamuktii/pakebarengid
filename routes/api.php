<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('api')->group(function () {
    // Endpoint untuk mengembalikan daftar nama untuk activity feed (non-descriptive path)
    Route::get('activity-feed/order-today', [\App\Http\Controllers\ActivityFeedController::class, 'names']);
    // Endpoint untuk mengambil satu activity event (public-friendly) — renamed to be less revealing
    Route::get('activity-feed/new-order', [\App\Http\Controllers\ActivityFeedController::class, 'next']);
    // Server-Sent Events stream for real-time activity notifications
    Route::get('activity-feed/stream', [\App\Http\Controllers\ActivityFeedController::class, 'stream']);
    // Trigger a broadcast of one activity (for testing)
    Route::post('activity-feed/broadcast', [\App\Http\Controllers\ActivityFeedController::class, 'broadcast']);
    // Long-poll endpoint (kept short-lived) for environments without SSE / WebSocket support
    Route::get('activity-feed/longpoll', [\App\Http\Controllers\ActivityFeedController::class, 'longpoll']);
});
