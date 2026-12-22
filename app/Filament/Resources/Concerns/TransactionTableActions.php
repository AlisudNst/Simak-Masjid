<?php

namespace App\Filament\Resources\Concerns;

use App\Services\TransactionApprovalService;

use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use App\Models\Pemasukan;

use Illuminate\Database\Eloquent\Model;

class TransactionTableActions
{
    public static function make(): array
    {
        return [

            // Melihat detail transaksi.
            ViewAction::make()
                ->visible(fn (Model $record) =>
                    auth()->user()?->can('view', $record) ?? false
                ),

            // Edit hanya jika Policy mengizinkan.
            EditAction::make()
                ->visible(fn (Model $record) =>
                    auth()->user()?->can('update', $record) ?? false
                ),

            // Persetujuan tahap pertama oleh Admin Masjid.
            Action::make('approve_admin')
                ->label('Setujui Tahap Admin')
                ->icon('heroicon-o-check-circle')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Persetujuan Admin Masjid')
                ->modalDescription(
                    'Apakah Anda yakin ingin menyetujui transaksi ini pada tahap pertama?'
                )
                ->visible(fn (Model $record) =>
                    auth()->user()?->can('adminApprove', $record) ?? false
                )
                ->action(function (Model $record) {
                    app(TransactionApprovalService::class)
                        ->approveByAdmin($record);

                    Notification::make()
                        ->title('Persetujuan tahap pertama berhasil')
                        ->success()
                        ->send();
                }),

            // Persetujuan final oleh Pengurus.
            Action::make('approve_pengurus')
                ->label('Persetujuan Final')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Persetujuan Final Pengurus')
                ->modalDescription(
                    'Transaksi yang disetujui akan masuk ke perhitungan saldo kas.'
                )
                ->visible(fn (Model $record) =>
                    auth()->user()?->can('pengurusApprove', $record) ?? false
                )
                ->action(function (Model $record) {
                    app(TransactionApprovalService::class)
                        ->approveByPengurus($record);

                    Notification::make()
                        ->title('Transaksi berhasil disetujui')
                        ->body('Transaksi telah berstatus final.')
                        ->success()
                        ->send();
                }),


            Action::make('download_evidence')
                ->label('Unduh Bukti')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->url(fn (Model $record) => route(
                    'transaksi.bukti',
                    [
                        'jenis' => $record instanceof Pemasukan
                            ? 'pemasukan'
                            : 'pengeluaran',
                        'record' => $record->getKey(),
                    ]
                ))
                ->visible(fn (Model $record) =>
                    filled($record->bukti_transaksi) &&
                    (auth()->user()?->can('viewEvidence', $record) ?? false)
                ),


            // Penolakan transaksi oleh Pengurus.
            Action::make('reject')
                ->label('Tolak Transaksi')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Penolakan Transaksi')
                ->form([
                    Textarea::make('alasan_penolakan')
                        ->label('Alasan Penolakan')
                        ->required()
                        ->minLength(5)
                        ->maxLength(2000),
                ])
                ->visible(fn (Model $record) =>
                    auth()->user()?->can('reject', $record) ?? false
                )
                ->action(function (
                    Model $record,
                    array $data
                ) {
                    app(TransactionApprovalService::class)
                        ->reject(
                            $record,
                            $data['alasan_penolakan']
                        );

                    Notification::make()
                        ->title('Transaksi berhasil ditolak')
                        ->body('Alasan penolakan berhasil dicatat.')
                        ->danger()
                        ->send();
                }),

        ];
    }
}
