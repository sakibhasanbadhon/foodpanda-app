<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SharedAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Shared authentication routes
Route::post('/shared-login', [SharedAuthController::class, 'sharedLogin']);
Route::post('/shared-logout', [SharedAuthController::class, 'sharedLogout']);
Route::get('/check-auth', [SharedAuthController::class, 'checkAuth']);
Route::get('/user', [SharedAuthController::class, 'getUser']);
