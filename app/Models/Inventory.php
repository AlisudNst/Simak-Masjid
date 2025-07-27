<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use HasFactory;
    protected $fillable =[
        'nama_barang',
        'jumlah',
        'satuan'
    ];

    public function pemasukanBarang(): HasMany
    {
        return $this->hasMany(PemasukanBarang::class, 'inventories_id');
    }
}
