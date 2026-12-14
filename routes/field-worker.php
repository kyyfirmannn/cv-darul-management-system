<?php

use App\Http\Controllers\FieldWorker\FieldWorkerController;
use Illuminate\Support\Facades\Route;

// Portal Kru Lapangan (Field Worker Portal) — Tahap 1: Beranda & Ringkasan Tugas Hari Ini
Route::prefix('kru')->name('kru.')->group(function () {
    Route::get('/', [FieldWorkerController::class, 'beranda'])->name('beranda');
    Route::get('/beranda', [FieldWorkerController::class, 'beranda'])->name('home');
});
