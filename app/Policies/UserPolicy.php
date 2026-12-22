<?php

namespace App\Policies;

use App\Models\User;
use App\Services\TenantContext;

class UserPolicy
{
    private function activeTenantId(): ?int
    {
        return app(TenantContext::class)->currentId();
    }

    private function sameTenant(User $record): bool
    {
        $tenantId = $this->activeTenantId();

        return $tenantId !== null
            && $record->tenant_id !== null
            && (int) $record->tenant_id === $tenantId;
    }

    /**
     * Hanya Super Admin yang dapat melihat daftar pengguna.
     */
    public function viewAny(User $user): bool
    {
        return $this->activeTenantId() !== null
            && $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    /**
     * Hanya Super Admin yang dapat melihat detail pengguna.
     */
    public function view(User $user, User $record): bool
    {
        return $this->sameTenant($record)
            && $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    /**
     * Hanya Super Admin yang dapat membuat pengguna.
     */
    public function create(User $user): bool
    {
        return $this->activeTenantId() !== null
            && $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    /**
     * Hanya Super Admin yang dapat mengedit pengguna.
     */
    public function update(User $user, User $record): bool
    {
        if (!$this->sameTenant($record)) {
            return false;
        }

        return $user->hasRole(User::ROLE_SUPER_ADMIN)
            && (int) $record->id !== (int) $user->id
            && $record->role !== User::ROLE_SUPER_ADMIN;
    }

    /**
     * Penghapusan permanen akun dinonaktifkan.
     * Riwayat transaksi dan audit harus tetap terjaga.
     */
    public function delete(User $user, User $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}