@extends('public.masjid.layout')

@section('title', 'Registrasi Masjid - SIMAK-Masjid')

@section('content')

<style>
    .registration-wrapper {
        max-width: 900px;
        margin: 30px auto;
    }

    .registration-card {
        background: white;
        padding: 25px;
        border-radius: 14px;
        margin-bottom: 22px;
        border: 1px solid #e5e7eb;
    }

    .registration-card h2 {
        margin-bottom: 8px;
    }

    .registration-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .registration-field {
        margin-bottom: 16px;
    }

    .registration-field label {
        display: block;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .registration-field input,
    .registration-field textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        box-sizing: border-box;
        background: white;
    }

    .registration-field textarea {
        min-height: 100px;
        resize: vertical;
    }

    .registration-help {
        display: block;
        color: #6b7280;
        font-size: 13px;
        margin-top: 6px;
    }

    .registration-required {
        color: #dc2626;
    }

    .registration-error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    .registration-alert {
        background: #fef2f2;
        color: #991b1b;
        padding: 15px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .registration-submit {
        width: 100%;
        border: none;
        cursor: pointer;
        font-size: 16px;
        padding: 14px;
    }

    @media(max-width: 650px) {
        .registration-grid {
            grid-template-columns: 1fr;
        }

        .registration-card {
            padding: 18px;
        }
    }
</style>

<div class="registration-wrapper">

    <section class="hero">
        <span class="badge">SIMAK-Masjid</span>

        <h1 style="margin-top:15px">
            Registrasi Masjid
        </h1>

        <p>
            Daftarkan masjid Anda untuk bergabung dengan
            sistem informasi dan manajemen masjid.
        </p>

        <p>
            Registrasi akan diperiksa dan disetujui oleh
            Super Admin sebelum akun dapat digunakan.
        </p>
    </section>

    @if($errors->any())
        <div class="registration-alert">
            <strong>Registrasi belum dapat diproses.</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('public.masjid.registrasi.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        {{-- IDENTITAS MASJID --}}
        <div class="registration-card">

            <h2>1. Identitas Masjid</h2>

            <p class="muted">
                Masukkan informasi resmi mengenai masjid.
            </p>

            <div class="registration-field">
                <label>
                    Nama Masjid
                    <span class="registration-required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    placeholder="Contoh: Masjid Al-Ikhlas"
                />
            </div>

            <div class="registration-field">
                <label>
                    Alamat Lengkap
                    <span class="registration-required">*</span>
                </label>

                <textarea
                    name="alamat"
                    required
                    maxlength="3000"
                    placeholder="Jalan, Desa/Gampong, Kecamatan, Kabupaten/Kota, Provinsi"
                >{{ old('alamat') }}</textarea>
            </div>

            <div class="registration-field">
                <label>
                    Nomor Telepon/WhatsApp Masjid
                    <span class="registration-required">*</span>
                </label>

                <input
                    type="text"
                    name="kontak"
                    value="{{ old('kontak') }}"
                    required
                    maxlength="50"
                    placeholder="Contoh: 081234567890"
                />
            </div>

            <div class="registration-field">
                <label>Logo Masjid (Opsional)</label>

                <input
                    type="file"
                    name="logo"
                    accept=".jpg,.jpeg,.png"
                />

                <span class="registration-help">
                    Format JPG atau PNG, maksimal 2 MB.
                </span>
            </div>

        </div>


        {{-- AKUN ADMIN --}}
        <div class="registration-card">

            <h2>2. Akun Admin Masjid</h2>

            <p class="muted">
                Admin Masjid bertanggung jawab mengelola
                data dan administrasi masjid.
            </p>

            <div class="registration-field">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="accounts[admin][name]"
                    value="{{ old('accounts.admin.name') }}"
                    required
                />
            </div>

            <div class="registration-field">
                <label>Email Login</label>
                <input
                    type="email"
                    name="accounts[admin][email]"
                    value="{{ old('accounts.admin.email') }}"
                    required
                />
            </div>

            <div class="registration-grid">

                <div class="registration-field">
                    <label>Password</label>
                    <input
                        type="password"
                        name="accounts[admin][password]"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    />
                </div>

                <div class="registration-field">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="accounts[admin][password_confirmation]"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    />
                </div>

            </div>

            <span class="registration-help">
                Password minimal 10 karakter.
            </span>

        </div>


        {{-- AKUN BENDAHARA --}}
        <div class="registration-card">

            <h2>3. Akun Bendahara</h2>

            <p class="muted">
                Bendahara bertanggung jawab mencatat pemasukan
                dan pengeluaran masjid.
            </p>

            <div class="registration-field">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="accounts[bendahara][name]"
                    value="{{ old('accounts.bendahara.name') }}"
                    required
                />
            </div>

            <div class="registration-field">
                <label>Email Login</label>
                <input
                    type="email"
                    name="accounts[bendahara][email]"
                    value="{{ old('accounts.bendahara.email') }}"
                    required
                />
            </div>

            <div class="registration-grid">

                <div class="registration-field">
                    <label>Password</label>
                    <input
                        type="password"
                        name="accounts[bendahara][password]"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    />
                </div>

                <div class="registration-field">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="accounts[bendahara][password_confirmation]"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    />
                </div>

            </div>

            <span class="registration-help">
                Password minimal 10 karakter.
            </span>

        </div>


        {{-- AKUN PENGURUS --}}
        <div class="registration-card">

            <h2>4. Akun Pengurus Berwenang</h2>

            <p class="muted">
                Pengurus Berwenang bertugas memeriksa dan
                memberikan persetujuan akhir transaksi keuangan.
            </p>

            <div class="registration-field">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="accounts[pengurus][name]"
                    value="{{ old('accounts.pengurus.name') }}"
                    required
                />
            </div>

            <div class="registration-field">
                <label>Email Login</label>
                <input
                    type="email"
                    name="accounts[pengurus][email]"
                    value="{{ old('accounts.pengurus.email') }}"
                    required
                />
            </div>

            <div class="registration-grid">

                <div class="registration-field">
                    <label>Password</label>
                    <input
                        type="password"
                        name="accounts[pengurus][password]"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    />
                </div>

                <div class="registration-field">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="accounts[pengurus][password_confirmation]"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    />
                </div>

            </div>

            <span class="registration-help">
                Password minimal 10 karakter.
            </span>

        </div>


        {{-- PENANGGUNG JAWAB --}}
        <div class="registration-card">

            <h2>5. Penanggung Jawab Pendaftaran</h2>

            <div class="registration-field">
                <label>Nama Penanggung Jawab</label>

                <input
                    type="text"
                    name="nama_penanggung_jawab"
                    value="{{ old('nama_penanggung_jawab') }}"
                    required
                />
            </div>

            <div class="registration-field">
                <label>Nomor Telepon/WhatsApp Penanggung Jawab</label>

                <input
                    type="text"
                    name="kontak_penanggung_jawab"
                    value="{{ old('kontak_penanggung_jawab') }}"
                    required
                    maxlength="50"
                />
            </div>

        </div>


        {{-- DOKUMEN BUKTI --}}
        <div class="registration-card">

            <h2>6. Bukti Keberadaan Masjid</h2>

            <p class="muted">
                Dokumen digunakan oleh Super Admin untuk
                memeriksa keaslian dan keberadaan masjid.
            </p>

            <div class="registration-field">
                <label>
                    Surat Keterangan Keberadaan Masjid
                    <span class="registration-required">*</span>
                </label>

                <input
                    type="file"
                    name="surat_keterangan"
                    accept=".pdf,.jpg,.jpeg,.png"
                    required
                />

                <span class="registration-help">
                    Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    Contoh: surat keterangan dari pemerintah desa/gampong,
                    KUA, atau instansi berwenang.
                </span>
            </div>

            <div class="registration-field">
                <label>
                    Foto Bangunan Masjid
                    <span class="registration-required">*</span>
                </label>

                <input
                    type="file"
                    name="foto_masjid"
                    accept=".jpg,.jpeg,.png"
                    required
                />

                <span class="registration-help">
                    Unggah foto bangunan masjid yang memperlihatkan
                    bagian depan dan papan nama masjid. Maksimal 5 MB.
                </span>
            </div>

            <div class="registration-field">
                <label>SK Pengurus/Takmir (Opsional)</label>

                <input
                    type="file"
                    name="sk_pengurus"
                    accept=".pdf,.jpg,.jpeg,.png"
                />

                <span class="registration-help">
                    Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                </span>
            </div>

            <div class="registration-field">
                <label>Dokumen Pendukung Lainnya (Opsional)</label>

                <input
                    type="file"
                    name="dokumen_pendukung"
                    accept=".pdf,.jpg,.jpeg,.png"
                />

                <span class="registration-help">
                    Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                </span>
            </div>

        </div>


        {{-- PERNYATAAN --}}
        <div class="registration-card">

            <label style="display:flex; gap:10px; align-items:flex-start">

                <input
                    type="checkbox"
                    name="persetujuan_data"
                    value="1"
                    required
                    style="margin-top:5px"
                />

                <span>
                    Saya menyatakan bahwa data dan dokumen yang
                    disampaikan benar, serta bersedia menjalani
                    proses verifikasi oleh Super Admin SIMAK-Masjid.
                    <span class="registration-required">*</span>
                </span>

            </label>

        </div>


        <button type="submit" class="btn registration-submit">
            Kirim Permohonan Registrasi Masjid
        </button>

    </form>

</div>

@endsection