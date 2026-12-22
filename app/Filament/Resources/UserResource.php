<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Services\TenantContext;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;

use Filament\Tables;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static ?string $navigationGroup = 'Administrasi';

    protected static ?int $navigationSort = 1;

    /**
     * Role yang boleh dibuat oleh pengguna saat ini.
     */
    public static function availableRoleOptions(): array
    {
        $actor = auth()->user();

        if (!$actor || !$actor->hasRole(User::ROLE_SUPER_ADMIN)) {
            return [];
        }

        return [
            User::ROLE_ADMIN_MASJID => 'Admin Masjid',
            User::ROLE_BENDAHARA => 'Bendahara',
            User::ROLE_PENGURUS => 'Pengurus Berwenang',
        ];
    }

    /**
     * Semua query User dibatasi ke tenant aktif.
     */
    public static function getEloquentQuery(): Builder
    {
        $tenantId = app(TenantContext::class)->requireId();

        return parent::getEloquentQuery()
            ->where('tenant_id', $tenantId)
            ->where('role', '!=', User::ROLE_SUPER_ADMIN);
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can(
            'viewAny',
            User::class
        ) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can(
            'create',
            User::class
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

    /**
     * Form pengguna.
     */
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\TextInput::make('name')
                ->label('Nama Lengkap')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            Forms\Components\Select::make('role')
                ->label('Role Pengguna')
                ->options(fn () => static::availableRoleOptions())
                ->required()
                ->native(false),

            Forms\Components\TextInput::make('password')
                ->label('Password')
                ->password()
                ->revealable()
                ->required(
                    fn (string $operation): bool =>
                        $operation === 'create'
                )
                ->dehydrated(fn ($state) => filled($state))
                ->afterStateHydrated(
                    fn ($component) => $component->state(null)
                )
                ->helperText(
                    'Kosongkan saat mengedit apabila password tidak ingin diubah.'
                )
                ->maxLength(255),

        ]);
    }

    /**
     * Tabel pengguna.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        User::ROLE_SUPER_ADMIN => 'danger',
                        User::ROLE_ADMIN_MASJID => 'success',
                        User::ROLE_BENDAHARA => 'info',
                        User::ROLE_PENGURUS => 'warning',
                        User::ROLE_JAMAAH => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->visible(fn () => static::canCreate()),
            ])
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
