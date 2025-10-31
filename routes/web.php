<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;

Route::get('/pelanggan', [PelangganController::class, 'index']);
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/pesanan', [PesananController::class, 'index']);
Route::get('/detail-pesanan', [DetailPesananController::class, 'index']);

