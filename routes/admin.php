<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::get('/inventaris', [AdminController::class, 'inventory'])->name('inventory');
    Route::get('/jadwal', [AdminController::class, 'schedule'])->name('schedule');
    Route::get('/monitoring-gps', [AdminController::class, 'fleet'])->name('fleet');
    Route::get('/keuangan', [AdminController::class, 'finance'])->name('finance');
    Route::get('/log-audit', [AdminController::class, 'audit'])->name('audit');
    Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings');

    Route::get('/preview-role/{role}', [AdminController::class, 'switchPreviewRole'])->name('preview-role');
});
