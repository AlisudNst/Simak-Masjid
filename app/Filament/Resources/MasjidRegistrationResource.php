<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasjidRegistrationResource\Pages;
use App\Models\MasjidRegistration;
use App\Models\User;
use App\Services\MasjidRegistrationApprovalService;
use DomainException;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class MasjidRegistrationResource extends Resource
{
    protected static ?string $model = MasjidRegistration::class;

    protected static ?string $navigationIcon =
        'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel =
        'Registrasi Masjid';

    protected static ?string $navigationGroup =
        'Platform';

    protected static ?int $navigationSort = 2;

    /**
     * Hanya Super Admin yang boleh melihat permohonan.
     */
    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole(
            User::ROLE_SUPER_ADMIN
        ) ?? false;
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    /**
     * Jangan gunakan tenant scope pada Resource ini.
     * Registrasi merupakan data tingkat platform.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'accounts',
                'documents',
                'reviewer',
                'tenant',
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        if (!static::canViewAny()) {
            return null;
        }

        $count = MasjidRegistration::query()
            ->where('status', 'pending')
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Masjid')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat')
                    ->limit(45)
                    ->wrap(),

                Tables\Columns\TextColumn::make('kontak')
                    ->label('Kontak Masjid'),

                Tables\Columns\TextColumn::make('nama_penanggung_jawab')
                    ->label('Penanggung Jawab')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Registrasi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending' => 'Menunggu Persetujuan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Diperiksa Oleh')
                    ->placeholder('-'),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Registrasi')
                    ->options([
                        'pending' => 'Menunggu Persetujuan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([

                /*
                 * Melihat detail permohonan.
                 */
                Action::make('detail')
                    ->label('Periksa')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Detail Registrasi Masjid')
                    ->modalWidth('5xl')
                    ->modalContent(fn (MasjidRegistration $record) =>
                        view(
                            'filament.resources.masjid-registration-detail',
                            [
                                'registration' => $record,
                            ]
                        )
                    )
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),

                /*
                 * Menyetujui registrasi.
                 */
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Registrasi Masjid')
                    ->modalDescription(
                        'Sistem akan membuat tenant baru dan tiga akun operasional. Pastikan semua identitas dan dokumen telah diperiksa.'
                    )
                    ->action(function (MasjidRegistration $record): void {
                        try {
                            $tenant = app(
                                MasjidRegistrationApprovalService::class
                            )->approve(
                                $record->id,
                                auth()->user()
                            );

                            Notification::make()
                                ->title('Registrasi Berhasil Disetujui')
                                ->body(
                                    'Tenant ' . $tenant->name .
                                    ' berhasil dibuat dengan slug ' .
                                    $tenant->slug . '.'
                                )
                                ->success()
                                ->send();

                        } catch (DomainException $exception) {
                            Notification::make()
                                ->title('Persetujuan Tidak Dapat Diproses')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();

                        } catch (Throwable $exception) {
                            report($exception);

                            Notification::make()
                                ->title('Terjadi Kesalahan')
                                ->body(
                                    'Persetujuan gagal. Periksa log aplikasi untuk mengetahui penyebabnya.'
                                )
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn (MasjidRegistration $record) =>
                        $record->status === 'pending'
                        && static::canViewAny()
                    ),

                /*
                 * Menolak registrasi dengan alasan wajib.
                 */
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->minLength(10)
                            ->maxLength(3000)
                            ->rows(5),
                    ])
                    ->modalHeading('Tolak Registrasi Masjid')
                    ->modalDescription(
                        'Tuliskan alasan penolakan secara jelas agar dapat menjadi catatan verifikasi.'
                    )
                    ->action(function (
                        MasjidRegistration $record,
                        array $data
                    ): void {
                        try {
                            app(
                                MasjidRegistrationApprovalService::class
                            )->reject(
                                $record->id,
                                auth()->user(),
                                $data['alasan_penolakan']
                            );

                            Notification::make()
                                ->title('Registrasi Ditolak')
                                ->body(
                                    'Permohonan masjid telah ditandai sebagai ditolak.'
                                )
                                ->success()
                                ->send();

                        } catch (DomainException $exception) {
                            Notification::make()
                                ->title('Penolakan Tidak Dapat Diproses')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();

                        } catch (Throwable $exception) {
                            report($exception);

                            Notification::make()
                                ->title('Terjadi Kesalahan')
                                ->body(
                                    'Penolakan gagal diproses. Periksa log aplikasi.'
                                )
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn (MasjidRegistration $record) =>
                        $record->status === 'pending'
                        && static::canViewAny()
                    ),

            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasjidRegistrations::route('/'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Registrasi Masjid';
    }

    public static function getPluralLabel(): string
    {
        return 'Registrasi Masjid';
    }
}