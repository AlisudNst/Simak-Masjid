<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pages.masjid-cover';
    protected static ?string $title = 'Beranda Masjid';
    protected static ?string $navigationLabel = 'Beranda';

    public function getHeading(): string
    {
        return 'Selamat Datang di Masjid Al-Ikhlas';
    }

    public function getSubheading(): string
    {
        return 'Bersama dalam Iman dan Kebaikan';
    }

    // Data Jadwal Sholat (Bisa diganti dengan query database)
    public function getPrayerTimes(): array
    {
        return [
            'subuh'    => '04:30',
            'dzuhur'  => '12:15',
            'ashar'    => '15:30',
            'maghrib'  => '18:20',
            'isya'     => '19:45',
        ];
    }
}