<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController; // Import AdminController

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute Halaman Utama (Homepage)
Route::get('/', function () {
    return view('home'); // Sesuaikan dengan nama view homepage Anda
});

// Rute Autentikasi (Register, Login, Logout)
Route::group([], function () {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Rute yang membutuhkan otentikasi (untuk pengguna biasa dan admin)
Route::middleware(['auth'])->group(function () {
    // Dashboard pengguna biasa
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard khusus admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});