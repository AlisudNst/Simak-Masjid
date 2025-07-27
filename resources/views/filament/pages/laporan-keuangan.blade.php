<x-filament::page>
    <form wire:submit.prevent="generateReport">
        {{ $this->form }}
        
        <button type="submit" class="filament-button filament-button-size-md inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors focus:outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset filament-button-primary bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700 focus:ring-white text-white shadow focus:ring-white">
            Generate Laporan
        </button>
    </form>

    @if($total_pemasukan || $total_pengeluaran)
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-8">
            <x-filament::card>
                <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">Total Pemasukan</h3>
                <p class="text-2xl text-green-600 dark:text-green-400">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</p>
            </x-filament::card>
            
            <x-filament::card>
                <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">Total Pengeluaran</h3>
                <p class="text-2xl text-red-600 dark:text-red-400">Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</p>
            </x-filament::card>
            
            <x-filament::card>
                <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">Saldo</h3>
                <p class="text-2xl {{ $saldo >= 0 ? 'text-blue-600 dark:text-blue-400' : 'text-red-600 dark:text-red-400' }}">
                    Rp {{ number_format($saldo, 0, ',', '.') }}
                </p>
            </x-filament::card>
        </div>

        <!-- Tabel Pemasukan -->
        <x-filament::card>
            <h3 class="font-bold text-lg mb-4 text-gray-800 dark:text-gray-200">Detail Pemasukan</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full w-full table-auto divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Sumber Dana</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Nominal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($dataPemasukan as $pemasukan)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($pemasukan->tanggal)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                @if($pemasukan->sumberDana)
                                    {{ $pemasukan->sumberDana->nama_sumber }}
                                @else
                                    <span class="text-gray-400 dark:text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-green-600 dark:text-green-400">
                                Rp {{ number_format($pemasukan->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                @if($pemasukan->sumberDana)
                                    {{ $pemasukan->sumberDana->keterangan }}
                                @else
                                    <span class="text-gray-400 dark:text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data pemasukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::card>

        <!-- Tabel Pemasukan Barang -->
        <x-filament::card>
            <h3 class="font-bold text-lg mb-4 text-gray-800 dark:text-gray-200">Detail Pemasukan Barang</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full w-full table-auto divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Sumber Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider w-1/4">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($dataPemasukanBarang as $pemasukanB)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($pemasukanB->tanggal)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                @if($pemasukanB->sumberDana)
                                    {{ $pemasukanB->sumberDana->nama_sumber }}
                                @else
                                    <span class="text-gray-400 dark:text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                @if($pemasukanB->inventory)
                                    {{ $pemasukanB->inventory->nama_barang }}
                                @else
                                    <span class="text-gray-400 dark:text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-green-600 dark:text-green-400">
                                {{ number_format($pemasukanB->jumlah_barang, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data pemasukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::card>

        <!-- Tabel Pengeluaran -->
        <x-filament::card class="mt-6">
            <h3 class="font-bold text-lg mb-4 text-gray-800 dark:text-gray-200">Detail Pengeluaran</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full w-full table-auto divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider">Nominal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($dataPengeluaran as $pengeluaran)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                {{ $pengeluaran->kategoriPengeluaran->nama_kategori ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-red-600 dark:text-red-400">
                                Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                {{ $pengeluaran->keterangan ?? '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data pengeluaran
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::card>
    @else
        <x-filament::card class="mt-4">
            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                Silakan pilih rentang tanggal dan klik "Generate Laporan" untuk melihat data
            </div>
        </x-filament::card>
    @endif
</x-filament::page>