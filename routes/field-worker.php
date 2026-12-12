<?php

use Illuminate\Support\Facades\Route;

// Dashboard Kru Lapangan (Field Crew Portal)
Route::get('/crew-dashboard', function () {
    return view('KruDashboard.crew-dashboard');
})->name('crew.dashboard');

Route::get('/jadwal-qc', function () {
    return view('KruDashboard.jadwal-qc');
})->name('crew.schedule');

// Profil & Riwayat Kru
Route::get('/profil-riwayat', function () {
    return view('KruDashboard.profil-riwayat');
})->name('crew.profil-riwayat');