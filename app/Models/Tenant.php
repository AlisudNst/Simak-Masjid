<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\MasjidRegistration;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'slug',
        'alamat',
        'kontak',
        'logo_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(
            User::class,
            'tenant_id'
        );
    }

    public function pemasukan(): HasMany
    {
        return $this->hasMany(
            Pemasukan::class,
            'tenant_id'
        );
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(
            Pengeluaran::class,
            'tenant_id'
        );
    }

    public function sumberDana(): HasMany
    {
        return $this->hasMany(
            SumberDana::class,
            'tenant_id'
        );
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(
            Inventory::class,
            'tenant_id'
        );
    }

    public function registration(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(
            MasjidRegistration::class,
            'tenant_id'
        );
    }
}