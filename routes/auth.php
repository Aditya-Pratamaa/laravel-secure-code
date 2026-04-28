<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Secure Authentication Routes (Laravel Breeze style)
|--------------------------------------------------------------------------
|
| These routes back the secure login/register/logout flows used throughout
| the application.  They are protected by the appropriate middleware so
| that guests cannot hit authenticated endpoints, and vice versa.
|
*/

// Public pages (only accessible to guests)
Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // Login
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Logged-in users
Route::middleware('auth')->group(function () {
    // Logout form
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
