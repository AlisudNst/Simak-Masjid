<?php

namespace App\Filament\Resources\KegiatanMasjidResource\Pages;

use App\Filament\Resources\KegiatanMasjidResource;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanMasjid extends EditRecord
{
    protected static string $resource = KegiatanMasjidResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}