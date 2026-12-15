<?php

use App\Http\Controllers\Client\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
Route::get('/pesanan/baru', [ClientController::class, 'catalog'])->name('client.catalog');
Route::get('/pesanan', [ClientController::class, 'orders'])->name('client.orders');
Route::get('/pesanan/lacak', [ClientController::class, 'tracking'])->name('client.tracking');
Route::get('/invoice', [ClientController::class, 'invoices'])->name('client.invoices');
Route::get('/profil', [ClientController::class, 'profile'])->name('client.profile');