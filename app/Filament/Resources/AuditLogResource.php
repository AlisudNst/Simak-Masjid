<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TenantContext;

use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Audit Log';

    protected static ?string $navigationGroup = 'Administrasi';

    protected static ?int $navigationSort = 2;

    /**
     * Hanya Super Admin dan Admin Masjid yang boleh melihat audit.
     */
    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasRole([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
            ])
            && app(TenantContext::class)->currentId() !== null;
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
     * Membatasi query berdasarkan tenant aktif.
     */
    public static function getEloquentQuery(): Builder
    {
        $tenantId = app(TenantContext::class)->requireId();

        return parent::getEloquentQuery()
            ->where('tenant_id', $tenantId);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    /**
     * Tabel riwayat aktivitas.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Aktivitas')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->placeholder('Sistem'),

                Tables\Columns\TextColumn::make('entitas')
                    ->label('Jenis Data')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Pemasukan' => 'success',
                        'Pengeluaran' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('aksi')
                    ->label('Aktivitas')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'create' => 'success',
                        'update' => 'info',
                        'delete' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Detail Aktivitas')
                    ->formatStateUsing(function ($state) {

                        $data = is_array($state)
                            ? $state
                            : json_decode($state ?? '', true);

                        if (!is_array($data)) {
                            return $state ?: '-';
                        }

                        // Aktivitas perubahan data
                        if (isset($data['perubahan'])) {

                            $hasil = [];

                            foreach ($data['perubahan'] as $field => $nilai) {

                                $sebelum = $nilai['sebelum'] ?? '-';
                                $sesudah = $nilai['sesudah'] ?? '-';

                                $hasil[] = ucfirst(str_replace('_', ' ', $field))
                                    . ": {$sebelum} → {$sesudah}";
                            }

                            return implode(', ', $hasil);
                        }

                        // Aktivitas penambahan data
                        if (isset($data['data'])) {
                            return 'Data baru berhasil ditambahkan';
                        }

                        return 'Aktivitas berhasil dicatat';
                    })
                    ->limit(80)
                    ->wrap(),

            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('entitas')
                    ->label('Jenis Data')
                    ->options([
                        'Pemasukan' => 'Pemasukan',
                        'Pengeluaran' => 'Pengeluaran',
                    ]),

                Tables\Filters\SelectFilter::make('aksi')
                    ->label('Jenis Aktivitas')
                    ->options([
                        'create' => 'Create',
                        'update' => 'Update',
                        'delete' => 'Delete',
                    ]),
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuditLogs::route('/'),
        ];
    }
}
