<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\PaketAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PembelianController;
use Illuminate\Support\Facades\Route;

// === Halaman Publik ===
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/{slug}', [PaketController::class, 'show'])->name('paket.show');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

// === Auth ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// === Pembelian (perlu login) ===
Route::post('/pembelian', [PembelianController::class, 'store'])
    ->name('pembelian.store')
    ->middleware('auth');

// === Admin ===
Route::prefix('admin')->name('admin.')->group(function () {
    // Login admin (guest)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login']);
    });
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/paket', [PaketAdminController::class, 'index'])->name('paket.index');
        Route::get('/paket/create', [PaketAdminController::class, 'create'])->name('paket.create');
        Route::post('/paket', [PaketAdminController::class, 'store'])->name('paket.store');
        Route::get('/paket/{paket}/edit', [PaketAdminController::class, 'edit'])->name('paket.edit');
        Route::put('/paket/{paket}', [PaketAdminController::class, 'update'])->name('paket.update');
    });
});