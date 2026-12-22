<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class BuktiTransaksiController extends Controller
{
    public function download(string $jenis, int $record)
    {
        // Menentukan model berdasarkan jenis transaksi.
        $modelClass = match ($jenis) {
            'pemasukan' => Pemasukan::class,
            'pengeluaran' => Pengeluaran::class,
            default => abort(404),
        };

        // Query tetap menggunakan Global Scope tenant.
        $transaksi = $modelClass::query()
            ->findOrFail($record);

        // Memeriksa hak akses pengguna.
        Gate::authorize('viewEvidence', $transaksi);

        $path = $transaksi->bukti_transaksi;

        abort_if(blank($path), 404);

        // Mencegah manipulasi path.
        $segments = explode('/', $path);

        abort_if(
            str_contains($path, '\\') ||
            in_array('..', $segments, true) ||
            in_array('.', $segments, true),
            404
        );

        // Setiap file wajib berasal dari direktori tenant
        // dan jenis transaksi yang sesuai.
        $expectedPrefix = sprintf(
            'tenants/%s/bukti/%s/',
            $transaksi->tenant_id,
            $jenis
        );

        abort_unless(
            str_starts_with($path, $expectedPrefix),
            404
        );

        // Mengambil file dari penyimpanan privat.
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($path),
            404
        );

        // File dikirim sebagai unduhan.
        return $disk->download(
            $path,
            basename($path)
        );
    }
}
