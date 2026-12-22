<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Inventory;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use App\Models\KegiatanMasjid;
use Illuminate\Support\Facades\Storage;

class PublicMasjidController extends Controller
{
    /**
     * Halaman pencarian seluruh masjid aktif.
     */
    public function index(Request $request)
    {
        $search = trim($request->input('q', ''));

        $masjids = Tenant::query()
            ->where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('public.masjid.index', compact(
            'masjids',
            'search'
        ));
    }

    /**
     * Halaman profil dan ringkasan satu masjid.
     */
    public function show(
        Tenant $tenant,
        TenantContext $context
    ) {
        abort_unless($tenant->is_active, 404);

        // Aktifkan tenant yang sedang dilihat pengunjung.
        $context->set($tenant->id);

        // Ringkasan transaksi yang sudah disetujui final.
        $totalPemasukan = Pemasukan::query()
            ->where('status', 'approved_pengurus')
            ->sum('nominal');

        $totalPengeluaran = Pengeluaran::query()
            ->where('status', 'approved_pengurus')
            ->sum('jumlah');

        $saldoKas = $totalPemasukan - $totalPengeluaran;

        // Jumlah jenis inventaris.
        $totalInventaris = Inventory::query()->count();

        // Penggunaan dana yang sudah disetujui final.
        $penggunaanDana = Pengeluaran::query()
            ->with([
                'kategoriPengeluaran',
                'kegiatanMasjid',
            ])
            ->where('status', 'approved_pengurus')
            ->orderByDesc('tanggal')
            ->take(8)
            ->get();

        // Kegiatan mendatang yang sudah dipublikasikan.
        $kegiatanMendatang = KegiatanMasjid::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->where('mulai_pada', '>=', now())
                    ->orWhere(function ($query) {
                        $query->whereNotNull('selesai_pada')
                            ->where('selesai_pada', '>=', now());
                    });
            })
            ->orderBy('mulai_pada')
            ->take(5)
            ->get();

        $riwayatKegiatan = KegiatanMasjid::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->whereNull('selesai_pada')
                        ->where('mulai_pada', '<', now());
                })->orWhere('selesai_pada', '<', now());
            })
            ->orderByDesc('mulai_pada')
            ->take(8)
            ->get();

        return view('public.masjid.show', compact(
            'tenant',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'totalInventaris',
            'penggunaanDana',
            'kegiatanMendatang',
            'riwayatKegiatan'
        ));
    }

    /**
     * Halaman identitas dan profil masjid.
     */
    public function profil(Tenant $tenant)
    {
        abort_unless($tenant->is_active, 404);

        $logoUrl = null;

        // Ambil URL logo jika tersedia di penyimpanan publik.
        if (
            $tenant->logo_path &&
            Storage::disk('public')->exists($tenant->logo_path)
        ) {
            $logoUrl = Storage::disk('public')->url(
                $tenant->logo_path
            );
        }

        return view('public.masjid.profil', compact(
            'tenant',
            'logoUrl'
        ));
    }
}