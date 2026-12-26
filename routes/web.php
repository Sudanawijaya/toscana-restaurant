<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/reservasi', [ReservationController::class, 'create'])->name('reservations.create');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/lupa-sandi', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/atur-ulang-sandi/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/atur-ulang-sandi', [PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::post('/reservasi', [ReservationController::class, 'store'])->middleware('throttle:10,1')->name('reservations.store');
    Route::get('/reservasi-saya', [ReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservasi-saya/{reservation}/batal', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    Route::post('/reservasi-saya/{reservation}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::put('/akun/sandi', [AccountController::class, 'password'])->name('account.password');
});

// Semua halaman admin wajib login dan ber-role admin.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::patch('reservasi/{reservation}/status', [Admin\ReservationController::class, 'status'])->name('reservations.status');
    Route::resource('reservasi', Admin\ReservationController::class)->except('show')
        ->parameters(['reservasi' => 'reservation'])->names('reservations');
    Route::resource('menu', Admin\MenuItemController::class)->except('show')
        ->parameters(['menu' => 'item'])->names('menu');
    Route::resource('kategori', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['kategori' => 'category'])->names('categories');
    Route::resource('meja', Admin\DiningTableController::class)->except('show')
        ->parameters(['meja' => 'table'])->names('tables');
    Route::resource('ulasan', Admin\ReviewController::class)->only(['index', 'update', 'destroy'])
        ->parameters(['ulasan' => 'review'])->names('reviews');
    Route::resource('pengguna', Admin\UserController::class)->only(['index', 'edit', 'update', 'destroy'])
        ->parameters(['pengguna' => 'user'])->names('users');
});
