<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 1. Halaman Buat Pesanan Baru
Route::get('/pesanan/baru', function () {
    return view('client.pesanan');
});

// 2. Halaman Pesanan & Lacak Logistik
Route::get('/pesanan/lacak', function () {
    return view('client.pesanan-lacak');
});

// 3. Halaman Invoice & Tagihan
Route::get('/invoice', function () {
    return view('client.invoice');
});
