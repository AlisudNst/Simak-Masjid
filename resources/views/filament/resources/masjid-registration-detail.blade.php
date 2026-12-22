<div class="space-y-6">

    {{-- IDENTITAS MASJID --}}
    <section class="space-y-2">
        <h2 class="text-lg font-bold">Identitas Masjid</h2>

        <p>
            <strong>Nama:</strong>
            {{ $registration->name }}
        </p>

        <p>
            <strong>Alamat:</strong>
            {{ $registration->alamat }}
        </p>

        <p>
            <strong>Kontak:</strong>
            {{ $registration->kontak }}
        </p>

        <p>
            <strong>Penanggung Jawab:</strong>
            {{ $registration->nama_penanggung_jawab }}
        </p>

        <p>
            <strong>Kontak Penanggung Jawab:</strong>
            {{ $registration->kontak_penanggung_jawab }}
        </p>

        <p>
            <strong>Tanggal Registrasi:</strong>
            {{ $registration->created_at->format('d/m/Y H:i') }}
        </p>
    </section>

    <hr>

    {{-- TIGA CALON AKUN --}}
    <section class="space-y-3">
        <h2 class="text-lg font-bold">Calon Akun Pengguna</h2>

        @foreach($registration->accounts as $account)
            <div class="rounded-lg border p-3 space-y-1">
                <p>
                    <strong>Role:</strong>
                    {{ $account->role }}
                </p>

                <p>
                    <strong>Nama:</strong>
                    {{ $account->name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $account->email }}
                </p>

                <p class="text-sm text-gray-500">
                    Password tidak ditampilkan untuk keamanan.
                </p>
            </div>
        @endforeach
    </section>

    <hr>

    {{-- DOKUMEN BUKTI --}}
    <section class="space-y-3">
        <h2 class="text-lg font-bold">Dokumen Bukti Masjid</h2>

        @forelse($registration->documents as $document)

            @php
                $jenis = match ($document->jenis_dokumen) {
                    'surat_keterangan' => 'Surat Keterangan Masjid',
                    'foto_masjid' => 'Foto Bangunan Masjid',
                    'sk_pengurus' => 'SK Pengurus/Takmir',
                    'dokumen_pendukung' => 'Dokumen Pendukung',
                    default => $document->jenis_dokumen,
                };
            @endphp

            <div class="rounded-lg border p-3">
                <p class="font-semibold">{{ $jenis }}</p>

                <p class="text-sm text-gray-500">
                    {{ $document->nama_file_asli }}
                </p>

                <p class="text-xs text-gray-500">
                    {{ number_format(($document->ukuran_file ?? 0) / 1024, 1) }} KB
                </p>

                <a
                    href="{{ route(
                        'admin.masjid-registrations.documents.download',
                        $document
                    ) }}"
                    class="text-primary-600 underline"
                    target="_blank"
                >
                    Unduh Dokumen
                </a>
            </div>

        @empty
            <p class="text-gray-500">
                Tidak ada dokumen yang ditemukan.
            </p>
        @endforelse
    </section>

    @if($registration->logo_path)
        <hr>

        <p class="text-sm text-gray-500">
            Logo masjid tersedia dan akan dipublikasikan setelah registrasi disetujui.
        </p>
    @endif

    @if($registration->status === 'rejected')
        <hr>

        <section>
            <h2 class="font-bold">Alasan Penolakan</h2>

            <p class="text-danger-600">
                {{ $registration->alasan_penolakan }}
            </p>
        </section>
    @endif

    @if($registration->tenant)
        <hr>

        <section>
            <h2 class="font-bold">Tenant yang Dibuat</h2>

            <p>{{ $registration->tenant->name }}</p>

            <p>Slug: {{ $registration->tenant->slug }}</p>
        </section>
    @endif

</div>