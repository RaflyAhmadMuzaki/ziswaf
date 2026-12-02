<?php

use App\Http\Controllers\Auditor\AuditLogController;
use App\Http\Controllers\Auditor\DashboardController;
use App\Http\Controllers\Auditor\MacroFinanceController;
use App\Http\Controllers\Auditor\StaffController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:auditor'])->prefix('auditor')->name('auditor.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/log-aktivitas', [AuditLogController::class, 'index'])->name('logs.index');
    Route::post('/log-aktivitas/verifikasi', [AuditLogController::class, 'verify'])->name('logs.verify');

    Route::get('/keuangan-makro', [MacroFinanceController::class, 'index'])->name('finance.index');

    Route::get('/staf', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staf', [StaffController::class, 'store'])->name('staff.store');
    Route::patch('/staf/{user}/status', [StaffController::class, 'toggleStatus'])->name('staff.toggle');
});
