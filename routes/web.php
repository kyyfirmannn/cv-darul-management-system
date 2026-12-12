<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Admin / Manager (OpsControl) fallback ke portal kru jika view dashboard belum dibuat
Route::get('/dashboard', function () {
    if (view()->exists('dashboard')) {
        return view('dashboard');
    }

    return redirect()->route('crew.dashboard');
})->name('dashboard');
