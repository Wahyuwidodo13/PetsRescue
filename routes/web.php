<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// Homepage
Route::get('/beranda', function () {
    return view('home.index');
})->name('home');

// Route autentikasi (register, login, logout)
Route::middleware(['guest', 'throttle:5,1'])->group(function () {
    // Proses daftar akun baru
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.store');

    // Proses masuk akun
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.store');
});

// Proses keluar akun
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Verifikasi OTP
Route::post('/verify-otp', [\App\Http\Controllers\AuthController::class, 'verifyOtp'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('otp.verify');

// Profil
Route::middleware('auth')->group(function () {
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});