<?php

namespace App\Filament\Resources\PemasukanResource\Pages;

use App\Filament\Resources\PemasukanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

use App\Models\User;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPemasukans extends ListRecords
{
    protected static string $resource = PemasukanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }


    public function getTabs(): array
    {
        $user = auth()->user();

        $tabs = [];

        // Antrean khusus Admin Masjid.
        if ($user?->hasRole(User::ROLE_ADMIN_MASJID)) {
            $tabs['antrean_admin'] = Tab::make('Menunggu Admin')
                ->modifyQueryUsing(
                    fn (Builder $query) => $query->where(
                        'status',
                        'pending'
                    )
                );
        }

        // Antrean khusus Pengurus Berwenang.
        if ($user?->hasRole(User::ROLE_PENGURUS)) {
            $tabs['antrean_pengurus'] = Tab::make('Antrean Pengurus')
                ->modifyQueryUsing(
                    fn (Builder $query) => $query->whereIn(
                        'status',
                        ['pending', 'approved_admin']
                    )
                );
        }

        $tabs['semua'] = Tab::make('Semua Transaksi');

        $tabs['disetujui'] = Tab::make('Disetujui Final')
            ->modifyQueryUsing(
                fn (Builder $query) => $query->where(
                    'status',
                    'approved_pengurus'
                )
            );

        $tabs['ditolak'] = Tab::make('Ditolak')
            ->modifyQueryUsing(
                fn (Builder $query) => $query->where(
                    'status',
                    'rejected'
                )
            );

        return $tabs;
    }

}
