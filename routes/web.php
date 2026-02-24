<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SharedAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
| */

Route::get('/', function () {
    return view('auth.login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::any('/logout', [LoginController::class, 'logout'])->name('logout');

// Explicit SSO Landing Route (optional, since middleware is now global)
Route::get('/shared-login', [SharedAuthController::class, 'sharedLoginRedirect'])->name('shared.login');

// Protected Routes (Protected by standard Laravel auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Testing / Debugging
Route::get('/debug-headers', function() {
    return [
        'session' => session()->all(),
        'auth_check' => auth()->check(),
        'user' => auth()->user(),
    ];
});