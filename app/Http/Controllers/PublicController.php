<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Models\Inventory;
use App\Models\PemasukanBarang;
use App\Models\Pemasukan;
use App\Models\SumberDana;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;

class PublicController extends Controller
{
    public function beranda()
    {
        $jadwalSholat = [
            'Subuh'    => '04:30',
            'Dzuhur'   => '12:15',
            'Ashar'    => '15:30',
            'Maghrib'  => '18:20',
            'Isya'     => '19:45'
        ];

        $kontakTakmir = [
            'Ketua Takmir' => 'Ustadz Ahmad (0812-3456-7890)',
            'Bendahara' => 'H. Muhammad (0813-4567-8901)'
        ];

        return view('public.beranda', compact('jadwalSholat', 'kontakTakmir'));
    }

    public function search(Request $request)
    {
        $keyword = $request->input('q');
        
        if (strtolower($keyword) === 'manajemen masjid') {
            return redirect()->route('public.beranda');
        }
        
        // Tambahkan logika pencarian lain jika diperlukan
        return back()->with('message', 'Hasil pencarian tidak ditemukan');
    }

    use ValidatesRequests;
    public function laporanKeuangan(Request $request)
    {
        $this->validate($request, [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($startDate && $endDate) {
            $total_pemasukan = Pemasukan::whereBetween('tanggal', [$startDate, $endDate])->sum('nominal');
            $total_pengeluaran = Pengeluaran::whereBetween('tanggal', [$startDate, $endDate])->sum('jumlah');
            $saldo = $total_pemasukan - $total_pengeluaran;

            $dataPemasukan = Pemasukan::with('sumberDana')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->orderBy('tanggal', 'desc')
                ->get();

            $dataPemasukanBarang = PemasukanBarang::with(['inventory', 'sumberDana'])
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->orderBy('tanggal', 'desc')
                ->get();

            $dataPengeluaran = Pengeluaran::with('kategoriPengeluaran')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->orderBy('tanggal', 'desc')
                ->get();

            return view('public.laporan-keuangan', compact(
                'total_pemasukan',
                'total_pengeluaran',
                'saldo',
                'dataPemasukan',
                'dataPemasukanBarang',
                'dataPengeluaran',
                'startDate',
                'endDate'
            ));
        }

        return view('public.laporan-keuangan');
    }

    public function listBarang()
    {
        $barang = Inventory::with('pemasukanBarang')->get();
        return view('public.list-barang', compact('barang'));
    }
}
