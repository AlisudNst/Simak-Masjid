@extends('public.masjid.layout')

@section('title', 'Transparansi Keuangan - ' . $tenant->name)

@section('content')

<section class="hero">

    <span class="badge">Laporan Keuangan Publik</span>

    <h1 style="margin-top:15px">
        Transparansi Keuangan
    </h1>

    <p>
        {{ $tenant->name }}
    </p>

    <p>
        Seluruh informasi berikut berasal dari transaksi
        yang telah mendapatkan persetujuan final Pengurus Berwenang.
    </p>

</section>

<div class="section-title">
    <h2>Ringkasan Keuangan</h2>
    <p>Akumulasi seluruh transaksi yang telah disetujui.</p>
</div>

<div class="grid">

    <div class="card">
        <div class="stat-label">Total Pemasukan</div>

        <div class="stat text-green">
            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <div class="stat-label">Total Pengeluaran</div>

        <div class="stat text-red">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <div class="stat-label">Saldo Kas</div>

        <div class="stat">
            Rp {{ number_format($saldoKas, 0, ',', '.') }}
        </div>
    </div>

</div>

{{-- REKAP BULANAN --}}

<div class="section-title">
    <h2>Rekapitulasi Keuangan Bulanan</h2>

    <p>
        Ringkasan pemasukan dan pengeluaran setiap bulan.
    </p>
</div>

@if($laporanBulanan->isNotEmpty())

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Periode</th>
                    <th class="text-right">Pemasukan</th>
                    <th class="text-right">Pengeluaran</th>
                    <th class="text-right">Selisih</th>
                </tr>
            </thead>

            <tbody>

                @php
                    $namaBulan = [
                        '01' => 'Januari',
                        '02' => 'Februari',
                        '03' => 'Maret',
                        '04' => 'April',
                        '05' => 'Mei',
                        '06' => 'Juni',
                        '07' => 'Juli',
                        '08' => 'Agustus',
                        '09' => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember',
                    ];
                @endphp

                @foreach($laporanBulanan as $laporan)

                    @php
                        [$tahun, $bulan] = explode(
                            '-',
                            $laporan['periode']
                        );
                    @endphp

                    <tr>

                        <td>
                            {{ $namaBulan[$bulan] ?? $bulan }}
                            {{ $tahun }}
                        </td>

                        <td class="text-right text-green">
                            Rp {{ number_format(
                                $laporan['total_pemasukan'],
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td class="text-right text-red">
                            Rp {{ number_format(
                                $laporan['total_pengeluaran'],
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td class="text-right">
                            Rp {{ number_format(
                                $laporan['saldo'],
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

@else

    <div class="empty">
        Belum ada laporan bulanan yang disetujui.
    </div>

@endif


{{-- RIWAYAT PEMASUKAN --}}

<div class="section-title">
    <h2>Riwayat Pemasukan</h2>

    <p>
        Seluruh transaksi pemasukan yang telah disetujui final.
    </p>
</div>

@if($pemasukans->count() > 0)

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Sumber Dana</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pemasukans as $index => $item)

                    <tr>

                        <td>
                            {{ $pemasukans->firstItem() + $index }}
                        </td>

                        <td>
                            {{ $item->tanggal->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $item->sumberDana?->nama_sumber ?? '-' }}
                        </td>

                        <td class="text-right text-green">
                            Rp {{ number_format(
                                (float) $item->nominal,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $pemasukans->links() }}
    </div>

@else

    <div class="empty">
        Belum terdapat pemasukan yang disetujui.
    </div>

@endif


{{-- RIWAYAT PENGELUARAN --}}

<div class="section-title">
    <h2>Riwayat Pengeluaran</h2>

    <p>
        Seluruh transaksi pengeluaran yang telah disetujui final.
    </p>
</div>

@if($pengeluarans->count() > 0)

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pengeluarans as $index => $item)

                    <tr>

                        <td>
                            {{ $pengeluarans->firstItem() + $index }}
                        </td>

                        <td>
                            {{ $item->tanggal->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $item->kategoriPengeluaran?->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            {{ $item->keterangan }}
                        </td>

                        <td class="text-right text-red">
                            Rp {{ number_format(
                                (float) $item->jumlah,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $pengeluarans->links() }}
    </div>

@else

    <div class="empty">
        Belum terdapat pengeluaran yang disetujui.
    </div>

@endif

<div style="margin-top:25px">
    <a
        href="{{ route('public.masjid.show', $tenant->slug) }}"
        class="muted"
    >
        &larr; Kembali ke profil masjid
    </a>
</div>

@endsection
