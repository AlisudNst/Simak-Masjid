@extends('public.masjid.layout')

@section('title', 'Registrasi Berhasil - SIMAK-Masjid')

@section('content')

<section class="hero" style="text-align:center; margin-top:40px">

    <div style="font-size:55px; margin-bottom:15px">
        ✓
    </div>

    <span class="badge">Permohonan Terkirim</span>

    <h1 style="margin-top:15px">
        Registrasi Masjid Berhasil Dikirim
    </h1>

    <p>
        Terima kasih telah mendaftarkan masjid Anda
        ke dalam sistem SIMAK-Masjid.
    </p>

    <p>
        Permohonan Anda telah masuk dan menunggu pemeriksaan
        serta persetujuan Super Admin.
    </p>

    <div class="card" style="margin-top:25px">

        <p class="muted">Nomor Referensi Registrasi</p>

        <h2 style="letter-spacing:1px">
            {{ $registrationCode }}
        </h2>

        <p class="muted">
            Simpan nomor referensi ini untuk keperluan konfirmasi
            dengan pihak pengelola SIMAK-Masjid.
        </p>

    </div>

    <p style="margin-top:25px">
        Ketiga akun yang didaftarkan belum dapat digunakan
        untuk login sebelum registrasi disetujui.
    </p>

    <a href="{{ route('public.masjid.index') }}" class="btn">
        Kembali ke Daftar Masjid
    </a>

</section>

@endsection