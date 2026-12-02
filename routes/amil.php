<?php

use App\Http\Controllers\Amil\CampaignController;
use App\Http\Controllers\Amil\DashboardController;
use App\Http\Controllers\Amil\DistributionController;
use App\Http\Controllers\Amil\SettingController;
use App\Http\Controllers\Amil\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:amil'])->prefix('amil')->name('amil.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kampanye', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::post('/kampanye', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::put('/kampanye/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/kampanye/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transaksi/{donation}/verifikasi', [TransactionController::class, 'verify'])->name('transactions.verify');
    Route::post('/transaksi/{donation}/tolak', [TransactionController::class, 'reject'])->name('transactions.reject');

    Route::get('/penyaluran', [DistributionController::class, 'index'])->name('distributions.index');
    Route::post('/penyaluran', [DistributionController::class, 'store'])->name('distributions.store');

    Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
});
