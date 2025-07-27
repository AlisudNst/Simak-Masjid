<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemasukan extends Model
{
   use HasFactory;
    protected $fillable =[
        'tanggal',
        'nominal',
        'sumber_danas_id',
        'sumber_danas_id'
    ];

    public function sumberdana(): BelongsTo
    {
        return $this->belongsTo(SumberDana::class, 'sumber_danas_id');
    } 

    protected $casts = [
        'tanggal' => 'date',
        'nominal',
        'sumber_danas_id'
    ];
}
