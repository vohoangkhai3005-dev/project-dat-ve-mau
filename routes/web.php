<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Hệ thống đặt vé DatVe
|--------------------------------------------------------------------------
*/

// Trang chủ và danh sách sự kiện
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Sự kiện
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/category/{category}', [EventController::class, 'byCategory'])->name('category');
    Route::get('/{event:slug}', [EventController::class, 'show'])->name('show');
    Route::get('/{event:slug}/seats', [EventController::class, 'selectSeats'])->name('seats');
});

// Đặt vé (yêu cầu đăng nhập)
Route::middleware('auth')->prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/checkout/{event:slug}', [BookingController::class, 'checkout'])->name('checkout');
    Route::post('/store', [BookingController::class, 'store'])->name('store');
    Route::get('/{booking:code}/confirmation', [BookingController::class, 'confirmation'])->name('confirmation');
    Route::get('/my-tickets', [BookingController::class, 'myTickets'])->name('my-tickets');
    Route::delete('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
});

// Thanh toán
Route::middleware('auth')->prefix('payment')->name('payment.')->group(function () {
    Route::post('/vnpay/create/{booking}', [PaymentController::class, 'vnpayCreate'])->name('vnpay.create');
    Route::get('/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('vnpay.return');
    Route::post('/momo/create/{booking}', [PaymentController::class, 'momoCreate'])->name('momo.create');
});

// AI Chatbot
Route::prefix('chatbot')->name('chatbot.')->group(function () {
    Route::post('/send', [ChatbotController::class, 'send'])->name('send');
    Route::get('/history', [ChatbotController::class, 'history'])->name('history')->middleware('auth');
    Route::post('/reset', [ChatbotController::class, 'reset'])->name('reset');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('events', EventManagementController::class);
    Route::get('/bookings', [DashboardController::class, 'bookings'])->name('bookings');
    Route::get('/users', [DashboardController::class, 'users'])->name('users');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
});
