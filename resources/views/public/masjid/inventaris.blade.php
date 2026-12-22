@extends('public.masjid.layout')

@section('title', 'Inventaris - ' . $tenant->name)

@section('content')

<section class="hero">

    <span class="badge">Inventaris Publik</span>

    <h1 style="margin-top:15px">
        Inventaris Barang Masjid
    </h1>

    <p>
        Daftar barang dan perlengkapan yang dimiliki
        {{ $tenant->name }}.
    </p>

</section>

<div class="section-title">

    <h2>Daftar Inventaris</h2>

    <p>
        Total {{ number_format($inventories->total(), 0, ',', '.') }}
        jenis barang tercatat.
    </p>

</div>

@if($inventories->count() > 0)

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th class="text-right">Jumlah</th>
                    <th>Satuan</th>
                </tr>
            </thead>

            <tbody>

                @foreach($inventories as $index => $item)

                    <tr>

                        <td>
                            {{ $inventories->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $item->nama_barang }}</strong>
                        </td>

                        <td class="text-right">
                            {{ number_format(
                                (float) $item->jumlah,
                                2,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td>
                            {{ $item->satuan }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $inventories->links() }}
    </div>

@else

    <div class="empty">
        <h3>Belum ada inventaris</h3>
        <p>Data inventaris masjid belum tersedia.</p>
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
