<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasjidRegistrationAccount extends Model
{
    protected $table = 'masjid_registration_accounts';

    protected $fillable = [
        'masjid_registration_id',
        'name',
        'email',
        'password_hash',
        'role',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(
            MasjidRegistration::class,
            'masjid_registration_id'
        );
    }
}