<?php

use App\Http\Controllers\FieldWorker\FieldWorkerController;
use Illuminate\Support\Facades\Route;

// Portal Kru Lapangan (Field Worker Portal)
Route::prefix('kru')->name('kru.')->group(function () {
    Route::get('/', [FieldWorkerController::class, 'beranda'])->name('beranda');
    Route::get('/beranda', [FieldWorkerController::class, 'beranda'])->name('home');
    Route::get('/jadwal', [FieldWorkerController::class, 'jadwal'])->name('jadwal');
});
