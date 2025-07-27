<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemasukanResource\Pages;
use App\Filament\Resources\PemasukanResource\RelationManagers;
use App\Models\Pemasukan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PemasukanResource extends Resource
{
    protected static ?string $model = Pemasukan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal')
                ->required(),

                Forms\Components\TextInput::make('nominal')
                ->required()
                ->prefix('Rp')
                ->inputMode('decimal')
                ->numeric()
                ->maxValue(99999999999999999),

                Forms\Components\Select::make('sumber_danas_id')
                ->label('Sumber Dana')
                ->relationship('SumberDana', 'nama_sumber')
                ->required(),

                Forms\Components\Select::make('sumber_danas_id')
                ->label('Keterangan')
                ->relationship('SumberDana', 'keterangan')
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal'),
                Tables\Columns\TextColumn::make('nominal')
                ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                ->sortable(),

                Tables\Columns\TextColumn::make('SumberDana.nama_sumber')
                ->label('Sumber Dana')
                ->sortable(),

                Tables\Columns\TextColumn::make('SumberDana.keterangan')
                ->label('Keterangan')
                ->sortable(),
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
}
