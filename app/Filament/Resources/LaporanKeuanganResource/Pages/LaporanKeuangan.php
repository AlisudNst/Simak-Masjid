<?php

namespace App\Filament\Resources\LaporanKeuanganResource\Pages;

use App\Filament\Resources\LaporanKeuanganResource;
use Filament\Resources\Pages\Page;

class LaporanKeuangan extends Page
{
    protected static string $resource = LaporanKeuanganResource::class;

    protected static string $view = 'filament.resources.laporan-keuangan-resource.pages.laporan-keuangan';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            LaporanKeuangan::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            LaporanKeuangan::class
        ) ?? false;
    }

    public static function canEdit(
        \Illuminate\Database\Eloquent\Model $record
    ): bool {
        return auth()->user()?->can(
            'update',
            $record
        ) ?? false;
    }

    public static function canDelete(
        \Illuminate\Database\Eloquent\Model $record
    ): bool {
        return false;
    }
}
