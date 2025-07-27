<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SumberDana extends Model
{
    use HasFactory;
    protected $fillable =[
        'nama_sumber',
        'keterangan'
    ];

    public function pemasukan(): HasMany
    {
        return $this->hasMany(Pemasukan::class);
    }
    public function pemasukanBarang(): HasMany
    {
        return $this->hasMany(PemasukanBarang::class);
    }
}
