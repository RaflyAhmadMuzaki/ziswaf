<?php

use App\Http\Controllers\Donatur\DonationController;
use App\Http\Controllers\Donatur\HomeController;
use App\Http\Controllers\Donatur\PrivacyDashboardController;
use App\Http\Controllers\Donatur\ZakatCalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kalkulator-zakat', [ZakatCalculatorController::class, 'index'])->name('kalkulator');

Route::middleware(['auth', 'role:donatur'])->group(function () {
    Route::get('/donasi', [DonationController::class, 'create'])->name('donasi.create');
    Route::post('/donasi', [DonationController::class, 'store'])->name('donasi.store');
    Route::get('/donasi/{donation}/pembayaran', [DonationController::class, 'payment'])->name('donasi.payment');
    Route::post('/donasi/{donation}/konfirmasi', [DonationController::class, 'confirmPayment'])->name('donasi.confirm');
    Route::get('/donasi/{donation}/sukses', [DonationController::class, 'success'])->name('donasi.success');
    Route::get('/donasi/{donation}/bukti', [DonationController::class, 'receipt'])->name('donasi.receipt');

    Route::get('/dasbor-privasi', [PrivacyDashboardController::class, 'index'])->name('donatur.privacy');
    Route::patch('/dasbor-privasi/donasi/{donation}', [PrivacyDashboardController::class, 'updateVisibility'])->name('donatur.privacy.visibility');
    Route::post('/dasbor-privasi/ekspor', [PrivacyDashboardController::class, 'exportJson'])->name('donatur.privacy.export');
    Route::post('/dasbor-privasi/hapus-akun', [PrivacyDashboardController::class, 'deleteAccount'])->name('donatur.privacy.delete');
});
