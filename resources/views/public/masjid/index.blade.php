@extends('public.masjid.layout')

@section('title', 'Cari Masjid - SIMAK-Masjid')

@section('content')

<section class="hero">

    <h1>Temukan Masjid Anda</h1>

    <p>
        Cari masjid dan akses informasi transparansi keuangan
        serta inventaris barang masjid secara terbuka.
        Tidak diperlukan login.
    </p>

    <form
        method="GET"
        action="{{ route('public.masjid.index') }}"
        class="search-form"
    >

        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama atau alamat masjid..."
        >

        <button class="btn btn-white" type="submit">
            Cari Masjid
        </button>

    </form>

</section>

<div class="section-title">
    <h2>Daftar Masjid</h2>
    <p>
        Pilih masjid untuk melihat laporan keuangan dan inventarisnya.
    </p>
</div>

@if($masjids->count() > 0)

    <div class="grid">

        @foreach($masjids as $masjid)

            <div class="card">

                <span class="badge">Masjid Aktif</span>

                <h3 style="margin-top:15px">
                    {{ $masjid->name }}
                </h3>

                <p>
                    {{ $masjid->alamat ?: 'Alamat belum tersedia.' }}
                </p>

                <a
                    href="{{ route('public.masjid.show', $masjid->slug) }}"
                    class="btn"
                >
                    Lihat Masjid
                </a>

            </div>

        @endforeach

    </div>

    <div class="pagination">
        {{ $masjids->links() }}
    </div>

@else

    <div class="empty">
        <h3>Masjid tidak ditemukan</h3>
        <p>Coba gunakan kata kunci pencarian yang berbeda.</p>
    </div>

@endif

@endsection
