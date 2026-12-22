<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

use App\Services\TenantContext;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    // Daftar role
    public const ROLE_SUPER_ADMIN = 'Super Admin';

    public const ROLE_ADMIN_MASJID = 'Admin Masjid';

    public const ROLE_BENDAHARA = 'Bendahara';

    public const ROLE_PENGURUS = 'Pengurus Berwenang';

    public const ROLE_JAMAAH = 'Jamaah';

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke tenant
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    // Pemeriksaan role pengguna
    public function hasRole(string|array $roles): bool
    {
        return in_array(
            $this->role,
            (array) $roles,
            true
        );
    }

    // Pembatasan daftar user berdasarkan tenant aktif
    public function scopeForCurrentTenant(
        Builder $query
    ): Builder {
        $tenantId = app(TenantContext::class)->requireId();

        return $query->where(
            'tenant_id',
            $tenantId
        );
    }

    // Hak akses masuk ke Filament Panel
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN_MASJID,
            self::ROLE_BENDAHARA,
            self::ROLE_PENGURUS,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi lama
    |--------------------------------------------------------------------------
    |
    | Pertahankan relasi ini apabila tabel masjids dan model Masjid
    | memang masih digunakan pada proyek Anda.
    |
    */

    public function masjid(): HasOne
    {
        return $this->hasOne(Masjid::class);
    }
}