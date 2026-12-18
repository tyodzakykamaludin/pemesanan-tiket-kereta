<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\TrainController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('home')
        : redirect()->route('login');
})->name('root');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/beranda', [HomeController::class, 'index'])->name('home');
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/jadwal/{schedule}/pesan', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/pesanan', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/pesanan/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/pesanan/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/pesanan/{booking}/bukti-pembayaran', [BookingController::class, 'uploadPaymentProof'])->name('bookings.payment-proof');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('trains', TrainController::class)->except('show');
    Route::resource('schedules', AdminScheduleController::class)->except('show');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::get('/bookings/{booking}/proof', [AdminBookingController::class, 'paymentProof'])->name('bookings.proof');
});
