<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPengeluaran extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'kategori_pengeluarans';

    protected $fillable = [
        'nama_kategori',
        'keterangan',
    ];

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(
            Pengeluaran::class,
            'kategori_pengeluarans_id'
        );
    }
}