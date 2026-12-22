<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanKeuangan extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'laporan_keuangans';

    protected $fillable = [
        'bulan',
        'tahun',
        'total_pemasukan',
        'total_pengeluaran',
        'saldo_akhir',
        'catatan',
    ];

    protected $casts = [
        'total_pemasukan' => 'decimal:2',
        'total_pengeluaran' => 'decimal:2',
        'saldo_akhir' => 'decimal:2',
    ];

    protected static ?string $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null
            && app(\App\Services\TenantContext::class)->currentId() !== null
            && in_array($user->role, [
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
                User::ROLE_BENDAHARA,
                User::ROLE_PENGURUS,
            ], true);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }
}