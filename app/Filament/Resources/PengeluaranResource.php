<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengeluaranResource\Pages;
use App\Filament\Resources\PengeluaranResource\RelationManagers;
use App\Models\Pengeluaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Model;
use App\Models\KegiatanMasjid;

use App\Filament\Resources\Concerns\TransactionTableActions;
use App\Services\TenantContext;

class PengeluaranResource extends Resource
{
    protected static ?string $model = Pengeluaran::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?int $navigationSort = 2;
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal Pengeluaran')
                ->required()
                ->default(now()),

            Forms\Components\Select::make('kategori_pengeluarans_id')
                ->label('Kategori Pengeluaran')
                ->relationship(
                    'kategoriPengeluaran',
                    'nama_kategori'
                )
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Select::make('kegiatan_masjid_id')
                ->label('Kegiatan Terkait')
                ->relationship(
                    'kegiatanMasjid',
                    'nama_kegiatan',
                    modifyQueryUsing: fn (Builder $query) =>
                        $query->orderByDesc('mulai_pada')
                )
                ->searchable()
                ->preload()
                ->nullable()
                ->helperText(
                    'Opsional. Pilih kegiatan masjid yang menggunakan dana ini.'
                ),
            Forms\Components\TextInput::make('jumlah')
                ->label('Jumlah Pengeluaran')
                ->numeric()
                ->prefix('Rp')
                ->required()
                ->minValue(0.01),
            Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->required()
                ->maxLength(255),
            Forms\Components\FileUpload::make('bukti_transaksi')
                ->label('Bukti Transaksi')
                ->disk('local')
                ->directory(fn () =>
                    'tenants/' .
                    app(TenantContext::class)->requireId() .
                    '/bukti/pengeluaran'
                )
                ->visibility('private')
                ->acceptedFileTypes([
                    'application/pdf',
                    'image/jpeg',
                    'image/png',
                ])
                ->maxSize(5120)
                ->downloadable(false)
                ->openable(false)
                ->previewable(false)
                ->helperText(
                    'Format PDF, JPG, atau PNG. Maksimal 5 MB.',
                ),

        ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'kategoriPengeluaran.nama_kategori'
                )
                    ->label('Kategori')
                    ->searchable(),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40),

                Tables\Columns\TextColumn::make('kegiatanMasjid.nama_kegiatan')
                    ->label('Kegiatan Terkait')
                    ->placeholder('Tidak terkait kegiatan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Pengeluaran')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->placeholder('Data lama'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pending' => 'warning',
                        'approved_admin' => 'info',
                        'approved_pengurus' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending' => 'Menunggu Admin',
                        'approved_admin' => 'Menunggu Pengurus',
                        'approved_pengurus' => 'Disetujui Final',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

            ])

            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'pending' => 'Menunggu Admin',
                        'approved_admin' => 'Menunggu Pengurus',
                        'approved_pengurus' => 'Disetujui Final',
                        'rejected' => 'Ditolak',
                    ]),
            ])

            ->defaultSort('tanggal', 'desc')

            ->actions(
                TransactionTableActions::make()
            )

            ->bulkActions([]);
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengeluarans::route('/'),
            'create' => Pages\CreatePengeluaran::route('/create'),
            'edit' => Pages\EditPengeluaran::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Pengeluaran';
    }

    public static function getPluralLabel(): string
    {
        return 'Pengeluaran';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            Pengeluaran::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            Pengeluaran::class
        ) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can(
            'update',
            $record
        ) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
