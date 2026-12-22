<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;

class SetupMasjid extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.setup-masjid';

    public static function canAccess(): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
