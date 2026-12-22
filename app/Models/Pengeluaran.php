<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use App\Models\Traits\ProtectsFinancialTransactions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Pengeluaran extends Model
{
    use HasFactory;
    use BelongsToTenant;
    use ProtectsFinancialTransactions;

    protected $table = 'pengeluarans';

    protected $fillable = [
        'tanggal',
        'jumlah',
        'kategori_pengeluarans_id',
        'kegiatan_masjid_id',
        'keterangan',
        'bukti_transaksi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
        'kategori_pengeluarans_id' => 'integer',
    ];

    // Relasi ke kategori pengeluaran
    public function kategoriPengeluaran(): BelongsTo
    {
        return $this->belongsTo(
            KategoriPengeluaran::class,
            'kategori_pengeluarans_id'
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

    public function kegiatanMasjid(): BelongsTo
    {
        return $this->belongsTo(
            KegiatanMasjid::class,
            'kegiatan_masjid_id'
        );
    }
}