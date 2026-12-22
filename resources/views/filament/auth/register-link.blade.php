<div class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-700">

    <p class="mb-3 text-center text-sm text-gray-600 dark:text-gray-400">
        Belum memiliki akun masjid?
    </p>

    <a
        href="{{ route('public.masjid.registrasi') }}"
        class="flex w-full items-center justify-center gap-2 rounded-lg
               bg-primary-600 px-4 py-2.5 text-sm font-semibold
               text-white shadow-sm transition
               hover:bg-primary-500
               focus:outline-none focus:ring-2
               focus:ring-primary-500 focus:ring-offset-2"
    >
        <x-heroicon-o-building-library class="h-5 w-5" />

        Registrasi Masjid
    </a>

    <p class="mt-3 text-center text-xs text-gray-500 dark:text-gray-400">
        Pendaftaran masjid memerlukan verifikasi dan persetujuan
        dari Super Admin SIMAK-Masjid.
    </p>

</div>