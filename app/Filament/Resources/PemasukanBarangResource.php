<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemasukanBarangResource\Pages;
use App\Filament\Resources\PemasukanBarangResource\RelationManagers;
use App\Models\PemasukanBarang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PemasukanBarangResource extends Resource
{
    protected static ?string $model = PemasukanBarang::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal')
                ->required(),

                Forms\Components\Select::make('inventories_id')
                ->label('Barang')
                ->relationship('Inventory', 'nama_barang'),
                

                Forms\Components\TextInput::make('jumlah_barang')
                ->required()
                ->inputMode('decimal')
                ->numeric()
                ->maxValue(10000),

                Forms\Components\Select::make('inventories_id')
                ->label('Satuan')
                ->relationship('Inventory', 'satuan'),

                Forms\Components\Select::make('sumber_danas_id')
                ->label('Sumber Dana')
                ->relationship('SumberDana', 'nama_sumber'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal'),
               Tables\Columns\TextColumn::make('Inventory.nama_barang')
                ->label('Barang')
                ->sortable(),
                
                Tables\Columns\TextColumn::make('jumlah_barang')
                ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                ->numeric(
                        decimalPlaces: 0,)
                ->sortable(),

                Tables\Columns\TextColumn::make('Inventory.satuan')
                ->label('Satuan')
                ->sortable(),

                Tables\Columns\TextColumn::make('SumberDana.nama_sumber')
                ->label('Sumber Barang')
                ->sortable()
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListPemasukanBarangs::route('/'),
            'create' => Pages\CreatePemasukanBarang::route('/create'),
            'edit' => Pages\EditPemasukanBarang::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Pemasukan Barang';
    }

    public static function getPluralLabel(): string
    {
        return 'Pemasukan Barang';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            PemasukanBarang::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            PemasukanBarang::class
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
