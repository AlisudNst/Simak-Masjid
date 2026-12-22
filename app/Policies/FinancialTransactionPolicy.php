<?php

namespace App\Policies;

use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Model;

class FinancialTransactionPolicy
{
    /**
     * Memastikan pengguna bekerja pada tenant yang sesuai.
     */
    private function hasActiveTenant(): bool
    {
        return app(TenantContext::class)->currentId() !== null;
    }

    /**
     * Memastikan transaksi berasal dari tenant aktif.
     */
    private function sameTenant(
        User $user,
        Model $record
    ): bool {
        $tenantId = app(TenantContext::class)->currentId();

        return $tenantId !== null
            && (int) $record->tenant_id === $tenantId;
    }

    /**
     * Hak melihat daftar transaksi.
     */
    public function viewAny(User $user): bool
    {
        return $this->hasActiveTenant()
            && $user->hasRole([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN_MASJID,
                User::ROLE_BENDAHARA,
                User::ROLE_PENGURUS,
            ]);
    }

    /**
     * Hak melihat detail transaksi.
     */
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

    /**
     * Hak membuat transaksi.
     */
    public function create(User $user): bool
    {
        return $this->hasActiveTenant()
            && $user->hasRole([
                User::ROLE_ADMIN_MASJID,
                User::ROLE_BENDAHARA,
            ]);
    }

    /**
     * Hak mengedit transaksi yang masih pending.
     */
    public function update(
        User $user,
        Model $record
    ): bool {
        if (!$this->sameTenant($user, $record)) {
            return false;
        }

        if ($record->status !== 'pending') {
            return false;
        }

        // Admin dapat mengedit semua transaksi pending.
        if ($user->hasRole(User::ROLE_ADMIN_MASJID)) {
            return true;
        }

        // Bendahara hanya dapat mengedit transaksi miliknya.
        return $user->hasRole(User::ROLE_BENDAHARA)
            && (int) $record->created_by === (int) $user->id;
    }

    /**
     * Persetujuan tahap pertama.
     */
    public function adminApprove(
        User $user,
        Model $record
    ): bool {
        return $this->sameTenant($user, $record)
            && $user->hasRole(User::ROLE_ADMIN_MASJID)
            && $record->status === 'pending';
    }

    /**
     * Persetujuan final.
     */
    public function pengurusApprove(
        User $user,
        Model $record
    ): bool {
        return $this->sameTenant($user, $record)
            && $user->hasRole(User::ROLE_PENGURUS)
            && in_array(
                $record->status,
                ['pending', 'approved_admin'],
                true
            );
    }

    /**
     * Penolakan oleh Pengurus Berwenang.
     */
    public function reject(
        User $user,
        Model $record
    ): bool {
        return $this->sameTenant($user, $record)
            && $user->hasRole(User::ROLE_PENGURUS)
            && in_array(
                $record->status,
                ['pending', 'approved_admin'],
                true
            );
    }

    /**
     * Melihat atau mengunduh bukti transaksi privat.
     */
    public function viewEvidence(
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

    /**
     * Transaksi tidak boleh dihapus.
     */
    public function delete(
        User $user,
        Model $record
    ): bool {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(
        User $user,
        Model $record
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Model $record
    ): bool {
        return false;
    }
}
