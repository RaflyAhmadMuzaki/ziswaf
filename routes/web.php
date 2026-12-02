<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PublicTransparencyController;
use Illuminate\Support\Facades\Route;

Route::get('/laporan-transparansi', [PublicTransparencyController::class, 'index'])->name('transparency.index');

require __DIR__ . '/donatur.php';
require __DIR__ . '/amil.php';
require __DIR__ . '/auditor.php';

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

if (app()->environment('local')) {
    Route::get('/dev/komponen', function () {
        return view('dev.components');
    })->name('dev.komponen');
}
