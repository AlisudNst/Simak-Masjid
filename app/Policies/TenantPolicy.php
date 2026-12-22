<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tenant;

class TenantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    public function view(
        User $user,
        Tenant $tenant
    ): bool {
        return $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    public function update(
        User $user,
        Tenant $tenant
    ): bool {
        return $user->hasRole(User::ROLE_SUPER_ADMIN);
    }

    public function delete(
        User $user,
        Tenant $tenant
    ): bool {
        // Tenant tidak boleh dihapus secara permanen.
        return false;
    }
}