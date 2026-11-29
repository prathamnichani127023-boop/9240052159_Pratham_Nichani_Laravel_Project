<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

/* ---------- Public ---------- */
Route::get('/', [User\RoomController::class, 'index'])->name('home');

/* ---------- Authentication ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/* ---------- User (guest) side ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('user.dashboard');

    Route::get('/rooms/{room}/book', [User\BookingController::class, 'create'])->name('user.bookings.create');
    Route::post('/rooms/{room}/book', [User\BookingController::class, 'store'])->name('user.bookings.store');

    Route::get('/my-bookings', [User\BookingController::class, 'index'])->name('user.bookings.index');
    Route::get('/my-bookings/{booking}', [User\BookingController::class, 'show'])->name('user.bookings.show');
    Route::patch('/my-bookings/{booking}/cancel', [User\BookingController::class, 'cancel'])->name('user.bookings.cancel');

    Route::get('/profile', [User\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [User\ProfileController::class, 'update'])->name('profile.update');
});

/* ---------- Admin side ---------- */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::patch('bookings/{booking}/cancel', [Admin\BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::resource('bookings', Admin\BookingController::class);

    Route::resource('rooms', Admin\RoomController::class)->except('show');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
});
