<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankController;
use Illuminate\Support\Facades\Route;

// redirect / to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth.user')->group(function () {
    Route::get('/dashboard', [BankController::class, 'dashboard'])->name('dashboard');

    Route::get('/send', [BankController::class, 'showSendMoney'])->name('send.show');
    Route::post('/send', [BankController::class, 'sendMoney'])->name('send.post');

    Route::get('/history', [BankController::class, 'history'])->name('history');

    Route::get('/profile', [BankController::class, 'profile'])->name('profile');
});
