<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\BoostController;
use App\Http\Controllers\ProfileController;

Route::get('/storage/{path}', function ($path) {
    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return Response::file(Storage::disk('public')->path($path));
})->where('path', '.*');

// Beranda (publik, langsung tampil saat membuka website)
Route::get('/', [ProductController::class, 'index'])->name('home');

// Detail barang (publik)
Route::get('/barang/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')->name('products.show');

// Hanya untuk tamu
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:10,1');

    // Lupa & Reset Password
    Route::get('/lupa-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/lupa-password', [ForgotPasswordController::class, 'sendOtp'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');

    // Login Google
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->middleware('throttle:15,1')
        ->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:15,1')
        ->name('auth.google.callback');
});

// Harus login
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    // Verifikasi OTP
    Route::get('/verifikasi-otp', [OtpController::class, 'show'])->name('otp.notice');
    Route::post('/verifikasi-otp', [OtpController::class, 'verify'])->middleware('throttle:6,1')->name('otp.verify');
    Route::post('/kirim-ulang-otp', [OtpController::class, 'resend'])->middleware('throttle:3,1')->name('otp.resend');

    // Harus login DAN sudah verifikasi OTP
    Route::middleware('otp.verified')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::delete('/profil/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

        Route::get('/barang/tambah', [ProductController::class, 'create'])->name('products.create');
        Route::post('/barang', [ProductController::class, 'store'])->middleware('throttle:20,1')->name('products.store');
        Route::get('/barang/{product}/edit', [ProductController::class, 'edit'])->whereNumber('product')->name('products.edit');
        Route::put('/barang/{product}', [ProductController::class, 'update'])->whereNumber('product')->name('products.update');
        Route::delete('/barang/{product}', [ProductController::class, 'destroy'])->whereNumber('product')->name('products.destroy');
        Route::post('/barang/{product}/boost', [BoostController::class, 'checkout'])->whereNumber('product')->middleware('throttle:10,1')->name('products.boost');
        Route::post('/boost/{orderId}/sync', [BoostController::class, 'sync'])->name('boost.sync');
    });
});

// Webhook resmi dari Midtrans (tanpa auth)
Route::post('/midtrans/callback', [BoostController::class, 'callback'])->name('midtrans.callback');