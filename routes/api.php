<?php

use App\Http\Controllers\Api\EventApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public endpoints
    Route::get('/events', [EventApiController::class, 'index']);
    Route::get('/events/{event}', [EventApiController::class, 'show']);
    Route::get('/events/{event}/seats', [EventApiController::class, 'seats']);

    // Chatbot endpoints (public, rate-limited)
    Route::post('/chatbot/message', [ChatbotController::class, 'send'])
        ->middleware('throttle:30,1');

    // Authenticated endpoints
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/bookings', [BookingApiController::class, 'store']);
        Route::get('/bookings/me', [BookingApiController::class, 'myBookings']);
        Route::get('/bookings/{booking}', [BookingApiController::class, 'show']);
    });
});
