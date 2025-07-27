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

class PengeluaranResource extends Resource
{
    protected static ?string $model = Pengeluaran::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal')
                ->required(),

                Forms\Components\TextInput::make('jumlah')
                ->required()
                ->prefix('Rp')
                ->inputMode('decimal')
                ->numeric()
                ->maxValue(99999999999999999),

                Forms\Components\Select::make('kategori_pengeluarans_id')
                ->label('Kategori')
                ->relationship('kategoriPengeluaran', 'nama_kategori')
                ->required()
                ->searchable()
                ->preload(),

                Forms\Components\Select::make('keterangan')
                ->label('Keterangan')
                ->options([
                    'Token Listrik' => 'Token Listrik',
                    'gaji marbot' => 'gaji marbot',
                    'kegiatan pengajian' => 'kegiatan pengajian',
                    'khotbah, ceramah' => 'khotbah, ceramah',
                    'santunan anak yatim' => 'santunan anak yatim',
                    'renovasi bangunan' => 'renovasi bangunan',
                    'pengadaan fasilitas baru' => 'pengadaan fasilitas baru',
                ])
                ->searchable()
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal'),

                Tables\Columns\TextColumn::make('KategoriPengeluaran.nama_kategori')
                ->label('Kategori')
                ->sortable(),
                
                Tables\Columns\TextColumn::make('keterangan'),
                
                Tables\Columns\TextColumn::make('jumlah')
                ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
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
}
