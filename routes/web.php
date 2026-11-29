<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
| Alias middleware "role" didaftarkan di sini agar berjalan di Laravel 10, 11, dan 12
| tanpa perlu mengubah Kernel.php / bootstrap/app.php.
*/
Route::aliasMiddleware('role', RoleMiddleware::class);

// ---- Halaman publik ----
Route::get('/', [PublicController::class, 'home'])->name('landing');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');

// ---- Tamu (belum login) ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Titik masuk setelah login: arahkan ke dashboard sesuai role.
// (/home = HOME bawaan Laravel 10, /dashboard = bawaan Laravel 11+)
$toDashboard = fn () => redirect()->route(Auth::user()->dashboardRoute());
Route::middleware('auth')->group(function () use ($toDashboard) {
    Route::get('/home', $toDashboard)->name('home');
    Route::get('/dashboard', $toDashboard);
});

// ---- Admin ----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
});

// ---- Pelanggan ----
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', fn () => view('customer.dashboard'))->name('dashboard');
});
