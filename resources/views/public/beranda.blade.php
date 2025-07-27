@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-green-700">Management Masjid</h1>
        <h2 class="text-xl mt-2 text-gray-600">Selamat Datang di Masjid Al-Ikhlas</h2>
        <p class="text-gray-500">Bersama dalam Iman dan Kebaikan</p>
    </div>

    <!-- Welcome Section -->
    <div class="mb-8 p-4 bg-green-50 rounded-lg">
        <h2 class="text-xl font-semibold text-green-700 mb-2">Selamat Datang di Masjid Al-Ikhlas</h2>
        <p class="text-gray-600">Bersama dalam Iman dan Kebaikan</p>
    </div>

    <hr class="my-6 border-gray-200">

    <!-- Jadwal Sholat -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-green-700 mb-4">Jadwal Sholat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-bold text-lg mb-2">Subuh</h3>
                <p class="text-gray-700">04:30</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-bold text-lg mb-2">Dzuhur</h3>
                <p class="text-gray-700">12:15</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-bold text-lg mb-2">Ashar</h3>
                <p class="text-gray-700">15:30</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-bold text-lg mb-2">Maghrib</h3>
                <p class="text-gray-700">18:20</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="font-bold text-lg mb-2">Isya</h3>
                <p class="text-gray-700">19:45</p>
            </div>
        </div>
    </div>

    <hr class="my-6 border-gray-200">

    <!-- Kontak Takmir -->
    <div>
        <h2 class="text-2xl font-semibold text-green-700 mb-4">Kontak Takmir</h2>
        <div class="bg-gray-50 p-4 rounded-lg">
            <div class="mb-3">
                <h3 class="font-bold text-lg">Ketua Takmir</h3>
                <p class="text-gray-700">Ustadz Ahmad (0812-3456-7890)</p>
            </div>
            <div>
                <h3 class="font-bold text-lg">Bendahara</h3>
                <p class="text-gray-700">H. Muhammad (0813-4567-8901)</p>
            </div>
        </div>
    </div>
</div>
@endsection