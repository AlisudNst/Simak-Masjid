<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemasukanBarang extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'pemasukan_barangs';

    protected $fillable = [
        'tanggal',
        'inventories_id',
        'jumlah_barang',
        'sumber_danas_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_barang' => 'decimal:2',
        'inventories_id' => 'integer',
        'sumber_danas_id' => 'integer',
    ];

    // Relasi ke sumber dana
    public function sumberDana(): BelongsTo
    {
        return $this->belongsTo(
            SumberDana::class,
            'sumber_danas_id'
        );
    }

    // Relasi ke inventaris
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(
            Inventory::class,
            'inventories_id'
        );
    }
}