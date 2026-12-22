<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicMasjidController;
use App\Http\Controllers\PublicTransparencyController;
use App\Http\Controllers\PublicInventoryController;
use App\Http\Controllers\BuktiTransaksiController;
use App\Http\Controllers\PublicMasjidRegistrationController;
use App\Http\Controllers\MasjidRegistrationDocumentController;


Route::get('/home', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/laporan-keuangan', [PublicController::class, 'laporanKeuangan'])
     ->name('laporan-keuangan');
Route::get('/list-barang', [PublicController::class, 'listBarang'])->name('list-barang');
Route::get('/cari-masjid', [PublicController::class, 'cariMasjid'])->name('cari-masjid');

// ==========================================
// PUBLIC WEBSITE SIMAK-MASJID
// Tidak membutuhkan login
// ==========================================

Route::get('/', [
    PublicMasjidController::class,
    'index',
])->name('public.masjid.index');

Route::get('/masjid/{tenant:slug}', [
    PublicMasjidController::class,
    'show',
])->name('public.masjid.show');

Route::get('/masjid/{tenant:slug}/transparansi', [
    PublicTransparencyController::class,
    'index',
])->name('public.masjid.transparansi');

Route::get('/masjid/{tenant:slug}/inventaris', [
    PublicInventoryController::class,
    'index',
])->name('public.masjid.inventaris');

Route::get(
    '/transaksi/{jenis}/{record}/bukti',
    [BuktiTransaksiController::class, 'download']
)
    ->whereIn('jenis', ['pemasukan', 'pengeluaran'])
    ->whereNumber('record')
    ->middleware('auth')
    ->name('transaksi.bukti');

Route::get('/masjid/{tenant:slug}/profil', [
    PublicMasjidController::class,
    'profil',
])->name('public.masjid.profil');

// ==========================================
// REGISTRASI MASJID PUBLIK
// ==========================================

Route::get('/registrasi-masjid', [
    PublicMasjidRegistrationController::class,
    'create',
])->name('public.masjid.registrasi');

Route::post('/registrasi-masjid', [
    PublicMasjidRegistrationController::class,
    'store',
])
    ->middleware('throttle:5,1')
    ->name('public.masjid.registrasi.store');

Route::get('/registrasi-masjid/berhasil', [
    PublicMasjidRegistrationController::class,
    'success',
])->name('public.masjid.registrasi.selesai');

/*
|--------------------------------------------------------------------------
| Dokumen Registrasi Masjid
|--------------------------------------------------------------------------
| Hanya Super Admin yang boleh mengunduh bukti.
*/

Route::get(
    '/admin/masjid-registrations/documents/{document}/download',
    [MasjidRegistrationDocumentController::class, 'download']
)
    ->middleware('auth')
    ->whereNumber('document')
    ->name('admin.masjid-registrations.documents.download');