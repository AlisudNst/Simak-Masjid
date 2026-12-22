<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventoryResource\Pages;
use App\Filament\Resources\InventoryResource\RelationManagers;
use App\Models\Inventory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InventoryResource extends Resource
{
    protected static ?string $model = Inventory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_barang')
                ->required()
                ->maxLength(999),

                Forms\Components\TextInput::make('satuan')
                ->required()
                ->maxLength(999),


                Forms\Components\TextInput::make('jumlah')
                ->required()
                ->inputMode('decimal')
                ->numeric()
                ->maxLength(99999999),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_barang')
                ->searchable(),
                
                Tables\Columns\TextColumn::make('jumlah')
                ->formatStateUsing(fn ($state) =>number_format($state, 0, ',', '.'))
                ->numeric(
                        decimalPlaces: 0,)
                ->sortable(),

                Tables\Columns\TextColumn::make('satuan')
                ->searchable(),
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
            'index' => Pages\ListInventories::route('/'),
            'create' => Pages\CreateInventory::route('/create'),
            'edit' => Pages\EditInventory::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'List Barang';
    }

    public static function getPluralLabel(): string
    {
        return 'List Barang';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            Inventory::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            Inventory::class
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
