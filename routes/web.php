<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home']);
Route::get('/home', [AuthController::class, 'home']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------------- ADMIN ----------------
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('rooms', Admin\RoomController::class)->except('show');
    Route::patch('rooms/{room}/toggle', [Admin\RoomController::class, 'toggle'])->name('rooms.toggle');
    Route::resource('customers', Admin\CustomerController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('bookings', Admin\BookingController::class);
    Route::patch('bookings/{booking}/status', [Admin\BookingController::class, 'status'])->name('bookings.status');

    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::patch('payments/{payment}', [Admin\PaymentController::class, 'update'])->name('payments.update');
    Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports');
});

// ---------------- USER ----------------
Route::middleware(['auth', RoleMiddleware::class . ':user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('rooms', [User\RoomController::class, 'index'])->name('rooms.index');
    Route::get('rooms/{room}', [User\RoomController::class, 'show'])->name('rooms.show');

    Route::get('bookings/history', [User\BookingController::class, 'history'])->name('bookings.history');
    Route::patch('bookings/{booking}/cancel', [User\BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::resource('bookings', User\BookingController::class)->except('destroy');

    Route::get('payments', [User\PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [User\PaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/pay', [User\PaymentController::class, 'pay'])->middleware('throttle:20,1')->name('payments.pay');

    Route::get('profile', [User\ProfileController::class, 'edit'])->name('profile');
    Route::put('profile', [User\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [User\ProfileController::class, 'password'])->name('profile.password');
});
