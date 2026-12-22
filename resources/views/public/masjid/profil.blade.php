@extends('public.masjid.layout')

@section('title', 'Profil ' . $tenant->name . ' - SIMAK-Masjid')

@section('content')

<section class="hero">

    <span class="badge">Profil Masjid</span>

    <div style="margin-top:20px">

        @if($logoUrl)
            <img
                src="{{ $logoUrl }}"
                alt="Logo {{ $tenant->name }}"
                style="
                    width:120px;
                    height:120px;
                    object-fit:contain;
                    background:white;
                    border-radius:12px;
                    padding:10px;
                    margin-bottom:20px;
                "
            >
        @else
            <div style="
                width:100px;
                height:100px;
                display:flex;
                align-items:center;
                justify-content:center;
                background:rgba(255,255,255,.15);
                border-radius:12px;
                font-size:45px;
                margin-bottom:20px;
            ">
                <i class="fas fa-mosque"></i>
            </div>
        @endif

    </div>

    <h1>
        {{ $tenant->name }}
    </h1>

    <p>
        Informasi identitas dan kontak resmi masjid
        yang terdaftar dalam SIMAK-Masjid.
    </p>

</section>


<div class="section-title">
    <h2>Identitas Masjid</h2>

    <p>
        Informasi dasar mengenai {{ $tenant->name }}.
    </p>
</div>


<div class="grid">

    {{-- NAMA MASJID --}}
    <div class="card">

        <div class="stat-label">
            <i class="fas fa-mosque"></i>
            Nama Masjid
        </div>

        <h3 style="margin-top:12px">
            {{ $tenant->name }}
        </h3>

    </div>


    {{-- ALAMAT --}}
    <div class="card">

        <div class="stat-label">
            <i class="fas fa-location-dot"></i>
            Alamat Masjid
        </div>

        <p style="margin-top:12px">
            {{ $tenant->alamat ?: 'Alamat masjid belum tersedia.' }}
        </p>

    </div>


    {{-- KONTAK --}}
    <div class="card">

        <div class="stat-label">
            <i class="fas fa-phone"></i>
            Kontak Masjid
        </div>

        <h3 style="margin-top:12px">
            {{ $tenant->kontak ?: 'Kontak masjid belum tersedia.' }}
        </h3>

        @if($tenant->kontak)
            <a
                href="https://wa.me/{{ preg_replace('/\D/', '', $tenant->kontak) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn"
                style="margin-top:12px"
            >
                <i class="fab fa-whatsapp"></i>
                Hubungi Masjid
            </a>
        @endif

    </div>


    {{-- STATUS --}}
    <div class="card">

        <div class="stat-label">
            <i class="fas fa-circle-check"></i>
            Status Masjid
        </div>

        <h3 style="margin-top:12px; color:#15803d">
            Masjid Terdaftar
        </h3>

        <p>
            Masjid ini telah terdaftar dan aktif
            dalam sistem SIMAK-Masjid.
        </p>

    </div>

</div>


<div class="section-title">
    <h2>Tentang Profil Masjid</h2>

    <p>
        Halaman ini menyediakan informasi identitas masjid
        agar dapat diketahui oleh jamaah dan masyarakat.
    </p>
</div>


<div class="card">

    <p>
        {{ $tenant->name }} merupakan masjid yang telah
        terdaftar dalam sistem SIMAK-Masjid.
    </p>

    <p>
        Untuk melihat informasi kegiatan, penggunaan dana,
        dan ringkasan informasi masjid, silakan kunjungi
        halaman Papan Informasi.
    </p>

    <a
        href="{{ route('public.masjid.show', $tenant->slug) }}"
        class="btn"
        style="margin-top:12px"
    >
        <i class="fas fa-clipboard-list"></i>
        Lihat Papan Informasi
    </a>

</div>


<div style="margin-top:25px">
    <a
        href="{{ route('public.masjid.index') }}"
        class="muted"
    >
        &larr; Kembali ke pencarian masjid
    </a>
</div>

@endsection