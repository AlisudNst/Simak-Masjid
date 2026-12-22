<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use App\Models\Traits\ProtectsFinancialTransactions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemasukan extends Model
{
    use HasFactory;
    use BelongsToTenant;
    use ProtectsFinancialTransactions;

    protected $table = 'pemasukans';

    protected $fillable = [
        'tanggal',
        'nominal',
        'sumber_danas_id',
        'bukti_transaksi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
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

    // Pengguna yang membuat transaksi
    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // Admin yang menyetujui tahap pertama
    public function adminApprover(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by_admin'
        );
    }

    // Pengurus yang memberikan persetujuan akhir
    public function pengurusApprover(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by_pengurus'
        );
    }
}