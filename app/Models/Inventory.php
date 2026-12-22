<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'inventories';

    protected $fillable = [
        'nama_barang',
        'jumlah',
        'satuan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function pemasukanBarang(): HasMany
    {
        return $this->hasMany(
            PemasukanBarang::class,
            'inventories_id'
        );
    }
}