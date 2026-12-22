<?php

namespace App\Filament\Pages;

use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantContext;

use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;

class SelectTenant extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationLabel = 'Pilih Masjid';

    protected static ?string $navigationGroup = 'Platform';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.select-tenant';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(
            User::ROLE_SUPER_ADMIN
        ) ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function mount(): void
    {
        $this->form->fill([
            'tenant_id' => session('active_tenant_id'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('tenant_id')
                    ->label('Pilih Masjid')
                    ->options(fn () => Tenant::query()
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all()
                    )
                    ->searchable()
                    ->required()
                    ->native(false),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(
            auth()->user()?->hasRole(User::ROLE_SUPER_ADMIN),
            403
        );

        $data = $this->form->getState();

        $tenant = Tenant::query()
            ->whereKey($data['tenant_id'])
            ->where('is_active', true)
            ->firstOrFail();

        // Simpan tenant aktif ke session Super Admin.
        session()->put('active_tenant_id', $tenant->id);

        // Bersihkan konteks tenant yang mungkin tersimpan.
        app(TenantContext::class)->clear();

        Notification::make()
            ->title('Masjid berhasil dipilih')
            ->body('Anda sedang mengelola ' . $tenant->name)
            ->success()
            ->send();

        $this->redirect('/admin');
    }
}
