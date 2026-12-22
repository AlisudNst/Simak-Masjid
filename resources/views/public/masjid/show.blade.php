@extends('public.masjid.layout')

@section('title', $tenant->name . ' - SIMAK-Masjid')

@section('content')

<section class="hero">

    <span class="badge">Informasi Masjid</span>

    <h1 style="margin-top:15px">
        {{ $tenant->name }}
    </h1>

    <p>
        {{ $tenant->alamat ?: 'Alamat masjid belum tersedia.' }}
    </p>

    @if($tenant->kontak)
        <p>
            Kontak Takmir: {{ $tenant->kontak }}
        </p>
    @endif

</section>

<div class="section-title">
    <h2>Ringkasan Informasi</h2>
    <p>Informasi keuangan dan inventaris {{ $tenant->name }}.</p>
</div>

<div class="grid">

    <div class="card">
        <div class="stat-label">Total Pemasukan</div>

        <div class="stat">
            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <div class="stat-label">Total Pengeluaran</div>

        <div class="stat" style="color:#dc2626">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <div class="stat-label">Saldo Kas</div>

        <div class="stat">
            Rp {{ number_format($saldoKas, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <div class="stat-label">Jumlah Jenis Inventaris</div>

        <div class="stat">
            {{ number_format($totalInventaris, 0, ',', '.') }}
            <span style="font-size:14px">jenis barang</span>
        </div>
    </div>

</div>

<div class="section-title">
    <h2>Papan Informasi Masjid</h2>
    <p>Informasi penggunaan dana dan kegiatan {{ $tenant->name }}.</p>
</div>

{{-- PENGGUNAAN DANA --}}
<div class="section-title">
    <h3>Penggunaan Dana Masjid</h3>
    <p>Daftar pengeluaran yang telah disetujui oleh pengurus.</p>
</div>

<div class="grid">

    @forelse($penggunaanDana as $pengeluaran)
        <div class="card">

            <div class="stat-label">
                {{ $pengeluaran->kategoriPengeluaran?->nama_kategori
                    ?? 'Pengeluaran Masjid' }}
            </div>

            <h3 style="margin-top:10px">
                {{ $pengeluaran->kegiatanMasjid?->nama_kegiatan
                    ?? 'Penggunaan Dana Masjid' }}
            </h3>

            <p>
                {{ $pengeluaran->keterangan
                    ?: 'Tidak ada keterangan tambahan.' }}
            </p>

            @if($pengeluaran->kegiatanMasjid)
                <p class="muted">
                    Kegiatan:
                    {{ $pengeluaran->kegiatanMasjid->nama_kegiatan }}
                </p>
            @endif

            <p class="muted">
                Tanggal:
                {{ $pengeluaran->tanggal?->format('d/m/Y') }}
            </p>

            <div class="stat">
                Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}
            </div>

        </div>
    @empty
        <div class="card">
            <p>Belum ada informasi penggunaan dana yang dapat ditampilkan.</p>
        </div>
    @endforelse

</div>


{{-- KEGIATAN MENDATANG --}}
<div class="section-title">
    <h2>Kegiatan Mendatang</h2>
    <p>Agenda kegiatan masjid yang akan dilaksanakan.</p>
</div>

<div class="grid">

    @forelse($kegiatanMendatang as $kegiatan)
        <div class="card">

            <span class="badge">Kegiatan Mendatang</span>

            <h3 style="margin-top:12px">
                {{ $kegiatan->nama_kegiatan }}
            </h3>

            <p>
                {{ $kegiatan->deskripsi
                    ?: 'Belum ada deskripsi kegiatan.' }}
            </p>

            <p class="muted">
                <strong>Tanggal:</strong>
                {{ $kegiatan->mulai_pada->format('d/m/Y H:i') }}
            </p>

            @if($kegiatan->selesai_pada)
                <p class="muted">
                    <strong>Selesai:</strong>
                    {{ $kegiatan->selesai_pada->format('d/m/Y H:i') }}
                </p>
            @endif

            <p class="muted">
                <strong>Lokasi:</strong>
                {{ $kegiatan->lokasi ?: 'Masjid' }}
            </p>

        </div>
    @empty
        <div class="card">
            <p>Belum ada kegiatan mendatang yang diumumkan.</p>
        </div>
    @endforelse

</div>


{{-- RIWAYAT KEGIATAN --}}
<div class="section-title">
    <h2>Riwayat Kegiatan</h2>
    <p>Dokumentasi informasi kegiatan masjid sebelumnya.</p>
</div>

<div class="grid">

    @forelse($riwayatKegiatan as $kegiatan)
        <div class="card">

            <span class="badge">Kegiatan Terlaksana</span>

            <h3 style="margin-top:12px">
                {{ $kegiatan->nama_kegiatan }}
            </h3>

            <p>
                {{ $kegiatan->deskripsi
                    ?: 'Tidak ada deskripsi kegiatan.' }}
            </p>

            <p class="muted">
                <strong>Tanggal:</strong>
                {{ $kegiatan->mulai_pada->format('d/m/Y H:i') }}
            </p>

            <p class="muted">
                <strong>Lokasi:</strong>
                {{ $kegiatan->lokasi ?: 'Masjid' }}
            </p>

        </div>
    @empty
        <div class="card">
            <p>Belum ada riwayat kegiatan yang dipublikasikan.</p>
        </div>
    @endforelse

</div>

<div class="grid">

</div>

<div style="margin-top:25px">
    <a href="{{ route('public.masjid.index') }}" class="muted">
        &larr; Kembali ke pencarian masjid
    </a>
</div>

@endsection
