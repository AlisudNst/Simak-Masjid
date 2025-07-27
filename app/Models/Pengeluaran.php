<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengeluaran extends Model
{
    use HasFactory;
    protected $fillable =[
        'tanggal',
        'jumlah',
        'kategori_pengeluarans_id',
        'keterangan'
    ];

    protected $casts = [
    'tanggal' => 'date',
    'jumlah',
    'kategori_pengeluarans_id',
    'keterangan'
    ];

    public function kategoriPengeluaran(): BelongsTo
    {
        return $this->belongsTo(KategoriPengeluaran::class, 'kategori_pengeluarans_id');
    } 
}
