<?php

namespace App\Policies;

use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Model;

class MasterDataPolicy
{
    private function sameTenant(
        User $user,
        Model $record
    ): bool {
        $tenantId = app(TenantContext::class)->currentId();

        return $tenantId !== null
            && (int) $record->tenant_id === $tenantId;
    }

    public function viewAny(User $user): bool
    {
        return app(TenantContext::class)->currentId() !== null
            && $user->hasRole([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
                User::ROLE_BENDAHARA,
                User::ROLE_PENGURUS,
            ]);
    }

    public function view(
        User $user,
        Model $record
    ): bool {
        return $this->sameTenant($user, $record)
            && $user->hasRole([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
                User::ROLE_BENDAHARA,
                User::ROLE_PENGURUS,
            ]);
    }

    public function create(User $user): bool
    {
        return app(TenantContext::class)->currentId() !== null
            && $user->hasRole([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
            ]);
    }

    public function update(
        User $user,
        Model $record
    ): bool {
        return $this->sameTenant($user, $record)
            && $user->hasRole([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
            ]);
    }

    public function delete(
        User $user,
        Model $record
    ): bool {
        // Data master yang memiliki relasi transaksi
        // tidak dihapus permanen melalui panel.
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
