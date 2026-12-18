<?php

use App\Http\Controllers\FieldWorker\FieldWorkerController;
use Illuminate\Support\Facades\Route;

// Portal Kru Lapangan (Field Worker Portal)
Route::prefix('kru')->name('kru.')->group(function () {
    Route::get('/', [FieldWorkerController::class, 'beranda'])->name('beranda');
    Route::get('/beranda', [FieldWorkerController::class, 'beranda'])->name('home');
    Route::get('/jadwal', [FieldWorkerController::class, 'jadwal'])->name('jadwal');
    Route::get('/tugas/{id?}', [FieldWorkerController::class, 'detailTugas'])->name('tugas.detail');
    Route::get('/lapor-kerusakan', [FieldWorkerController::class, 'laporKerusakan'])->name('lapor-kerusakan');
    Route::get('/peta-rute/{id?}', [FieldWorkerController::class, 'petaRute'])->name('gps');
    Route::get('/upah', [FieldWorkerController::class, 'upah'])->name('upah');
});
