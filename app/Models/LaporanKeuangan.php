<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanKeuangan extends Model
{
    use HasFactory;
    protected $fillable =[
        'bulan',
        'tahun',
        'total_pemasukan',
        'total_pengeluaran',
        'saldo_akhir',
        'catatan'
    ];
}
