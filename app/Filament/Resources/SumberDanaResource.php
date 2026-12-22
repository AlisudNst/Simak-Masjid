<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SumberDanaResource\Pages;
use App\Filament\Resources\SumberDanaResource\RelationManagers;
use App\Models\SumberDana;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SumberDanaResource extends Resource
{
    protected static ?string $model = SumberDana::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_sumber')
                ->required()
                ->maxLength(20),


                Forms\Components\TextInput::make('keterangan')
                ->required()
                ->maxLength(500),

                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_sumber')
                ->searchable(),
                
                Tables\Columns\TextColumn::make('keterangan'),
                
              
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
            'index' => Pages\ListSumberDanas::route('/'),
            'create' => Pages\CreateSumberDana::route('/create'),
            'edit' => Pages\EditSumberDana::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Sumber Dana';
    }

    public static function getPluralLabel(): string
    {
        return 'Sumber Dana';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            SumberDana::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            SumberDana::class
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
