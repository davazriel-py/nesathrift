<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BoostController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductCommentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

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

// Profil publik penjual & semua produknya
Route::get('/penjual/{user:username}', [SellerController::class, 'show'])
    ->name('sellers.show');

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

    // Tutup banner peringatan dari Admin/Owner
    Route::post('/peringatan/{warning}/baca', [AdminController::class, 'dismissWarning'])
        ->whereNumber('warning')
        ->name('warnings.dismiss');

    // Riwayat Notifikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'read'])
        ->whereNumber('notification')
        ->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');
    Route::delete('/notifikasi/{notification}', [NotificationController::class, 'destroy'])
        ->whereNumber('notification')
        ->name('notifications.destroy');
    Route::delete('/notifikasi-dibaca', [NotificationController::class, 'clearRead'])
        ->name('notifications.clear-read');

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

        // Tandai Terjual & Batalkan Terjual
        Route::post('/barang/{product}/terjual', [DashboardController::class, 'markSold'])->whereNumber('product')->name('products.mark-sold');
        Route::post('/barang/{product}/tersedia', [DashboardController::class, 'markAvailable'])->whereNumber('product')->name('products.mark-available');

        // Komentar & Balasan Produk
        Route::post('/barang/{product}/komentar', [ProductCommentController::class, 'store'])
            ->whereNumber('product')
            ->middleware('throttle:30,1')
            ->name('products.comments.store');
        Route::delete('/barang/{product}/komentar/{comment}', [ProductCommentController::class, 'destroy'])
            ->whereNumber(['product', 'comment'])
            ->name('products.comments.destroy');

        // Chat Web & Pencatat Klik WhatsApp
        Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
        Route::post('/barang/{product}/chat', [ChatController::class, 'start'])->whereNumber('product')->name('chat.start');
        Route::post('/chat/{conversation}/kirim', [ChatController::class, 'send'])->whereNumber('conversation')->middleware('throttle:60,1')->name('chat.send');
        Route::get('/chat/{conversation}/pesan', [ChatController::class, 'messages'])->whereNumber('conversation')->name('chat.messages');
        Route::get('/barang/{product}/whatsapp', [ChatController::class, 'whatsapp'])->whereNumber('product')->name('products.whatsapp');

        // Panel Moderasi (Khusus Owner & Admin)
        Route::middleware('staff')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::post('/users/{user}/promote', [AdminController::class, 'promoteAdmin'])->whereNumber('user')->name('users.promote');
            Route::post('/users/{user}/demote', [AdminController::class, 'demoteAdmin'])->whereNumber('user')->name('users.demote');
            Route::post('/users/{user}/ban', [AdminController::class, 'banUser'])->whereNumber('user')->name('users.ban');
            Route::post('/users/{user}/unban', [AdminController::class, 'unbanUser'])->whereNumber('user')->name('users.unban');
            Route::post('/users/{user}/warn', [AdminController::class, 'warnUser'])->whereNumber('user')->name('users.warn');
            Route::post('/pengumuman', [NotificationController::class, 'storeAnnouncement'])->name('announcements.store');
        });
    });
});

// Webhook resmi dari Midtrans (tanpa auth)
Route::post('/midtrans/callback', [BoostController::class, 'callback'])->name('midtrans.callback');