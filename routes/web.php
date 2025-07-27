<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;


Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/laporan-keuangan', [PublicController::class, 'laporanKeuangan'])
     ->name('laporan-keuangan');
Route::get('/list-barang', [PublicController::class, 'listBarang'])->name('list-barang');