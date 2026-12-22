<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KegiatanMasjidResource\Pages;
use App\Models\KegiatanMasjid;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class KegiatanMasjidResource extends Resource
{
    protected static ?string $model = KegiatanMasjid::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Kegiatan Masjid';

    protected static ?string $navigationGroup = 'Administrasi';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\TextInput::make('nama_kegiatan')
                ->label('Nama Kegiatan')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi Kegiatan')
                ->rows(4)
                ->nullable(),

            Forms\Components\DateTimePicker::make('mulai_pada')
                ->label('Tanggal dan Waktu Mulai')
                ->required()
                ->seconds(false),

            Forms\Components\DateTimePicker::make('selesai_pada')
                ->label('Tanggal dan Waktu Selesai')
                ->nullable()
                ->seconds(false)
                ->rules([
                    'nullable',
                    'date',
                    'after_or_equal:mulai_pada',
                ]),

            Forms\Components\TextInput::make('lokasi')
                ->label('Lokasi Kegiatan')
                ->maxLength(255)
                ->nullable(),

            Forms\Components\Select::make('status')
                ->label('Status Publikasi')
                ->options([
                    'draft' => 'Draft - Belum Ditampilkan',
                    'published' => 'Dipublikasikan',
                ])
                ->default('draft')
                ->required()
                ->native(false),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('mulai_pada')
                    ->label('Waktu Mulai')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('selesai_pada')
                    ->label('Waktu Selesai')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('lokasi')
                    ->label('Lokasi')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'draft' => 'Draft',
                        'published' => 'Dipublikasikan',
                        default => $state,
                    }),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Publikasi')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Dipublikasikan',
                    ]),
            ])
            ->defaultSort('mulai_pada', 'desc')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (Model $record) =>
                        static::canEdit($record)
                    ),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKegiatanMasjids::route('/'),
            'create' => Pages\CreateKegiatanMasjid::route('/create'),
            'edit' => Pages\EditKegiatanMasjid::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            KegiatanMasjid::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            KegiatanMasjid::class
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