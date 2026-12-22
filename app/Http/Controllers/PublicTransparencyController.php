<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Services\TenantContext;

class PublicTransparencyController extends Controller
{
    public function index(
        Tenant $tenant,
        TenantContext $context
    ) {
        abort_unless($tenant->is_active, 404);

        // Menetapkan tenant berdasarkan slug URL.
        $context->set($tenant->id);

        // Hanya transaksi yang sudah disetujui final.
        $totalPemasukan = Pemasukan::query()
            ->where('status', 'approved_pengurus')
            ->sum('nominal');

        $totalPengeluaran = Pengeluaran::query()
            ->where('status', 'approved_pengurus')
            ->sum('jumlah');

        $saldoKas = $totalPemasukan - $totalPengeluaran;

        // Rekap pemasukan per bulan.
        $pemasukanBulanan = Pemasukan::query()
            ->where('status', 'approved_pengurus')
            ->selectRaw("
                DATE_FORMAT(tanggal, '%Y-%m') AS periode,
                SUM(nominal) AS total
            ")
            ->groupByRaw("DATE_FORMAT(tanggal, '%Y-%m')")
            ->pluck('total', 'periode');

        // Rekap pengeluaran per bulan.
        $pengeluaranBulanan = Pengeluaran::query()
            ->where('status', 'approved_pengurus')
            ->selectRaw("
                DATE_FORMAT(tanggal, '%Y-%m') AS periode,
                SUM(jumlah) AS total
            ")
            ->groupByRaw("DATE_FORMAT(tanggal, '%Y-%m')")
            ->pluck('total', 'periode');

        // Menggabungkan periode pemasukan dan pengeluaran.
        $periode = $pemasukanBulanan->keys()
            ->merge($pengeluaranBulanan->keys())
            ->unique()
            ->sortDesc()
            ->values();

        $laporanBulanan = $periode->map(function ($bulan) use (
            $pemasukanBulanan,
            $pengeluaranBulanan
        ) {
            $masuk = (float) ($pemasukanBulanan[$bulan] ?? 0);

            $keluar = (float) ($pengeluaranBulanan[$bulan] ?? 0);

            return [
                'periode' => $bulan,
                'total_pemasukan' => $masuk,
                'total_pengeluaran' => $keluar,
                'saldo' => $masuk - $keluar,
            ];
        });

        // Semua pemasukan final, dengan pagination.
        $pemasukans = Pemasukan::query()
            ->with('sumberDana')
            ->where('status', 'approved_pengurus')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'pemasukan_page');

        // Semua pengeluaran final, dengan pagination.
        $pengeluarans = Pengeluaran::query()
            ->with('kategoriPengeluaran')
            ->where('status', 'approved_pengurus')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'pengeluaran_page');

        return view('public.masjid.transparansi', compact(
            'tenant',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'laporanBulanan',
            'pemasukans',
            'pengeluarans'
        ));
    }
}