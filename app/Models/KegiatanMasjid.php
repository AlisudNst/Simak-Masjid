<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KegiatanMasjid extends Model
{
    use BelongsToTenant;

    protected $table = 'kegiatan_masjids';

    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'mulai_pada',
        'selesai_pada',
        'lokasi',
        'status',
        'created_by',
    ];

    protected $casts = [
        'mulai_pada' => 'datetime',
        'selesai_pada' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(
            Pengeluaran::class,
            'kegiatan_masjid_id'
        );
    }
}