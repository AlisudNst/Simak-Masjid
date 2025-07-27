<?php

namespace App\Filament\Resources\LaporanKeuanganResource\Pages;

use App\Filament\Resources\LaporanKeuanganResource;
use Filament\Resources\Pages\Page;

class LaporanKeuangan extends Page
{
    protected static string $resource = LaporanKeuanganResource::class;

    protected static string $view = 'filament.resources.laporan-keuangan-resource.pages.laporan-keuangan';
}
