<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PemasukanBarang extends Model
{
    use HasFactory;
    protected $fillable =[
        'tanggal',
        'inventories_id',
        'jumlah_barang',
        'inventories_id',
        'sumber_danas_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function sumberdana(): BelongsTo
    {
        return $this->belongsTo(SumberDana::class, 'sumber_danas_id');
    } 
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventories_id');
    } 
}
