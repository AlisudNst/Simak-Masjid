<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;

class TenantContext
{
    protected ?int $tenantId = null;

    /**
     * Menetapkan tenant untuk request saat ini.
     */
    public function set(int $tenantId): void
    {
        $tenant = Tenant::query()
            ->whereKey($tenantId)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            throw new AuthorizationException(
                'Tenant tidak ditemukan atau tidak aktif.'
            );
        }

        $this->tenantId = (int) $tenant->id;
    }

    /**
     * Mengambil tenant aktif.
     */
    public function currentId(): ?int
    {
        // Tenant yang ditetapkan secara eksplisit,
        // misalnya dari halaman publik berdasarkan slug.
        if ($this->tenantId !== null) {
            return $this->tenantId;
        }

        $user = Auth::user();

        if (!$user) {
            return null;
        }

        // Super Admin harus memilih tenant terlebih dahulu.
        if ($user->role === 'Super Admin') {
            $activeTenantId = session('active_tenant_id');

            if (!$activeTenantId) {
                return null;
            }

            $tenant = Tenant::query()
                ->whereKey($activeTenantId)
                ->where('is_active', true)
                ->first();

            return $tenant ? (int) $tenant->id : null;
        }

        // Pengguna biasa menggunakan tenant miliknya.
        return $user->tenant_id
            ? (int) $user->tenant_id
            : null;
    }

    /**
     * Mengambil tenant dan menolak jika belum tersedia.
     */
    public function requireId(): int
    {
        $tenantId = $this->currentId();

        if (!$tenantId) {
            throw new AuthorizationException(
                'Tenant belum dipilih atau pengguna belum terhubung dengan masjid.'
            );
        }

        return $tenantId;
    }

    /**
     * Menghapus tenant context.
     */
    public function clear(): void
    {
        $this->tenantId = null;
    }
}