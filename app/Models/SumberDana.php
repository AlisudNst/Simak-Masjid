<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SumberDana extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'sumber_danas';

    protected $fillable = [
        'nama_sumber',
        'keterangan',
    ];

    // Relasi ke transaksi pemasukan
    public function pemasukan(): HasMany
    {
        return $this->hasMany(
            Pemasukan::class,
            'sumber_danas_id'
        );
    }

    // Relasi ke pemasukan barang
    public function pemasukanBarang(): HasMany
    {
        return $this->hasMany(
            PemasukanBarang::class,
            'sumber_danas_id'
        );
    }
}