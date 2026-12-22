<?php

namespace App\Filament\Resources\MasjidRegistrationResource\Pages;

use App\Filament\Resources\MasjidRegistrationResource;
use Filament\Resources\Pages\ListRecords;

class ListMasjidRegistrations extends ListRecords
{
    protected static string $resource =
        MasjidRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}