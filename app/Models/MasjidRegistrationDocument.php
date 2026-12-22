<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasjidRegistrationDocument extends Model
{
    protected $table = 'masjid_registration_documents';

    protected $fillable = [
        'masjid_registration_id',
        'jenis_dokumen',
        'file_path',
        'nama_file_asli',
        'mime_type',
        'ukuran_file',
    ];

    protected $hidden = [
        'file_path',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(
            MasjidRegistration::class,
            'masjid_registration_id'
        );
    }
}