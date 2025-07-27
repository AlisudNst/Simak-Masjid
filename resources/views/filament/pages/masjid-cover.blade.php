<x-filament::page>
    <!-- Header Section -->
    <div class="text-center mb-12">
        <img 
            src="{{ asset('images/masjid-logo.png') }}" 
            alt="Logo Masjid" 
            class="w-32 h-32 mx-auto mb-4 rounded-full border-4 border-green-500 dark:border-green-300"
        >
        <h1 class="text-4xl font-bold text-green-700 dark:text-green-300">{{ $this->getHeading() }}</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 mt-2">{{ $this->getSubheading() }}</p>
    </div>

    <!-- Jadwal Sholat Section -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg mb-8 border border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-semibold text-center text-green-700 dark:text-green-300 mb-6">
            Jadwal Sholat Hari Ini
        </h2>
        
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($this->getPrayerTimes() as $sholat => $waktu)
                <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow border border-gray-100 dark:border-gray-600 text-center transition-all hover:scale-105">
                    <p class="font-bold text-green-700 dark:text-green-300 mb-2">{{ ucfirst($sholat) }}</p>
                    <p class="text-lg font-mono dark:text-gray-100 bg-gray-50 dark:bg-gray-600 rounded py-1">{{ $waktu }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Kontak Section -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-semibold text-center text-gray-700 dark:text-gray-200 mb-6">
            Kontak Takmir
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                <p class="font-bold text-gray-700 dark:text-gray-200">Ketua Takmir</p>
                <p class="text-green-600 dark:text-green-300 mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Ustadz Ahmad (0812-3456-7890)
                </p>
            </div>
            
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                <p class="font-bold text-gray-700 dark:text-gray-200">Bendahara</p>
                <p class="text-green-600 dark:text-green-300 mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    H. Muhammad (0813-4567-8901)
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">
        <p>© {{ date('Y') }} created by M. Alisud Nasution.</p>
    </div>
</x-filament::page>