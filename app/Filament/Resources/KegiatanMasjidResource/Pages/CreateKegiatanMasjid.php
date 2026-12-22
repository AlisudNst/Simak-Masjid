<?php

namespace App\Filament\Resources\KegiatanMasjidResource\Pages;

use App\Filament\Resources\KegiatanMasjidResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKegiatanMasjid extends CreateRecord
{
    protected static string $resource = KegiatanMasjidResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}