<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasjidRegistration extends Model
{
    protected $table = 'masjid_registrations';

    protected $fillable = [
        'name',
        'alamat',
        'kontak',
        'logo_path',
        'nama_penanggung_jawab',
        'kontak_penanggung_jawab',
        'status',
        'alasan_penolakan',
        'reviewed_by',
        'reviewed_at',
        'tenant_id',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function accounts(): HasMany
    {
        return $this->hasMany(
            MasjidRegistrationAccount::class,
            'masjid_registration_id'
        );
    }

    public function documents(): HasMany
    {
        return $this->hasMany(
            MasjidRegistrationDocument::class,
            'masjid_registration_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(
            Tenant::class,
            'tenant_id'
        );
    }
}