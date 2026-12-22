<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemasukanResource\Pages;
use App\Filament\Resources\Concerns\TransactionTableActions;
use App\Filament\Resources\PemasukanResource\RelationManagers;
use App\Models\Pemasukan;
use App\Models\User;
use App\Services\TenantContext;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Model;

class PemasukanResource extends Resource
{
    protected static ?string $model = Pemasukan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?int $navigationSort = 1;
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal Pemasukan')
                ->required()
                ->default(now()),

            Forms\Components\Select::make('sumber_danas_id')
                ->label('Sumber Dana')
                ->relationship('sumberDana', 'nama_sumber')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\TextInput::make('nominal')
                ->label('Nominal Pemasukan')
                ->numeric()
                ->prefix('Rp')
                ->required()
                ->minValue(0.01),

            Forms\Components\FileUpload::make('bukti_transaksi')
                ->label('Bukti Transaksi')
                ->disk('local')
                ->directory(fn () =>
                    'tenants/' .
                    app(TenantContext::class)->requireId() .
                    '/bukti/pemasukan'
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
                    'Format PDF, JPG, atau PNG. Maksimal 5 MB.'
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
                Tables\Columns\TextColumn::make('sumberDana.nama_sumber')
                    ->label('Sumber Dana')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nominal')
                    ->label('Nominal')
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
            'index' => Pages\ListPemasukans::route('/'),
            'create' => Pages\CreatePemasukan::route('/create'),
            'edit' => Pages\EditPemasukan::route('/{record}/edit'),
        ];
    }
    public static function getModelLabel(): string
    {
        return 'Pemasukan';
    }
    public static function getPluralLabel(): string
    {
        return 'Pemasukan';
    }
    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            Pemasukan::class
        ) ?? false;
    }
    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            Pemasukan::class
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
}
