<?php

use App\Http\Controllers\FieldWorker\FieldWorkerController;
use Illuminate\Support\Facades\Route;

// Dashboard Kru Lapangan (Field Crew Portal)
Route::get('/crew-dashboard', function () {
    return view('KruDashboard.crew-dashboard');
})->name('crew.dashboard');

Route::get('/jadwal-qc', function () {
    return view('KruDashboard.jadwal-qc');
})->name('crew.schedule');

// Pelaporan Kerusakan / Kehilangan
Route::get('/lapor-kerusakan', [FieldWorkerController::class, 'damageReport'])
    ->name('crew.lapor-kerusakan');
Route::post('/lapor-kerusakan', [FieldWorkerController::class, 'storeDamageReport'])
    ->name('crew.lapor-kerusakan.store');

// Profil & Riwayat Kru
Route::get('/profil-riwayat', function () {
    return view('KruDashboard.profil-riwayat');
})->name('crew.profil-riwayat');