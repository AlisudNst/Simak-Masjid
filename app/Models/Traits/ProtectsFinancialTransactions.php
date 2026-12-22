<?php

namespace App\Models\Traits;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

trait ProtectsFinancialTransactions
{
    protected static function bootProtectsFinancialTransactions(): void
    {
        // Transaksi baru selalu berstatus pending.
        static::creating(function (Model $model) {
            $actor = Auth::user();

            if ($actor) {
                Gate::authorize('create', get_class($model));
            }

            $model->status = 'pending';
            $model->created_by = Auth::id();

            $model->approved_by_admin = null;
            $model->approved_by_pengurus = null;
            $model->alasan_penolakan = null;
        });

        static::updating(function (Model $model) {
            $oldStatus = $model->getOriginal('status');
            $newStatus = $model->status;
            $actor = Auth::user();

            $dirty = array_keys($model->getDirty());

            // Transaksi final tidak dapat diubah.
            if (in_array($oldStatus, [
                'approved_pengurus',
                'rejected',
            ], true)) {
                throw new AuthorizationException(
                    'Transaksi final tidak dapat diubah.'
                );
            }

            // Pembuat transaksi tidak boleh diganti.
            if ($model->isDirty('created_by')) {
                throw new AuthorizationException(
                    'Pembuat transaksi tidak boleh diganti.'
                );
            }

            $approvalFields = [
                'approved_by_admin',
                'approved_by_pengurus',
                'alasan_penolakan',
            ];

            foreach ($approvalFields as $field) {
                if (
                    $model->isDirty($field) &&
                    !$model->isDirty('status')
                ) {
                    throw new AuthorizationException(
                        'Informasi persetujuan tidak dapat diubah langsung.'
                    );
                }
            }

            // Persetujuan tahap pertama sudah mengunci
            // data keuangan dan bukti transaksi.
            if ($oldStatus === 'approved_admin') {
                $allowedChanges = [
                    'status',
                    'approved_by_pengurus',
                    'alasan_penolakan',
                    'updated_at',
                ];

                if (count(array_diff($dirty, $allowedChanges)) > 0) {
                    throw new AuthorizationException(
                        'Transaksi yang telah disetujui Admin tidak boleh diedit.'
                    );
                }
            }

            // Perubahan biasa pada transaksi pending.
            if (!$model->isDirty('status')) {
                if ($actor) {
                    Gate::authorize('update', $model);
                }

                return;
            }

            if (!$actor) {
                throw new AuthorizationException(
                    'Pengguna tidak terautentikasi.'
                );
            }

            // Ketika status berubah, hanya field workflow
            // yang boleh ikut berubah.
            $allowedWorkflowChanges = [
                'status',
                'approved_by_admin',
                'approved_by_pengurus',
                'alasan_penolakan',
                'updated_at',
            ];

            if (
                count(array_diff(
                    $dirty,
                    $allowedWorkflowChanges
                )) > 0
            ) {
                throw new AuthorizationException(
                    'Data transaksi tidak boleh diubah bersamaan dengan persetujuan.'
                );
            }

            // Admin Masjid memberikan persetujuan tahap pertama.
            if ($newStatus === 'approved_admin') {
                $valid =
                    $oldStatus === 'pending' &&
                    $actor->role === User::ROLE_ADMIN_MASJID &&
                    (int) $model->approved_by_admin === (int) $actor->id &&
                    $model->approved_by_pengurus === null &&
                    $model->alasan_penolakan === null;

                if (!$valid) {
                    throw new AuthorizationException(
                        'Persetujuan tahap pertama tidak diizinkan.'
                    );
                }

                return;
            }

            // Pengurus memberikan persetujuan final.
            if ($newStatus === 'approved_pengurus') {
                $valid =
                    in_array(
                        $oldStatus,
                        ['pending', 'approved_admin'],
                        true
                    ) &&
                    $actor->role === User::ROLE_PENGURUS &&
                    (int) $model->approved_by_pengurus === (int) $actor->id &&
                    $model->alasan_penolakan === null;

                if (!$valid) {
                    throw new AuthorizationException(
                        'Persetujuan final tidak diizinkan.'
                    );
                }

                return;
            }

            // Pengurus menolak transaksi.
            if ($newStatus === 'rejected') {
                $valid =
                    in_array(
                        $oldStatus,
                        ['pending', 'approved_admin'],
                        true
                    ) &&
                    $actor->role === User::ROLE_PENGURUS &&
                    (int) $model->approved_by_pengurus === (int) $actor->id &&
                    filled($model->alasan_penolakan);

                if (!$valid) {
                    throw new AuthorizationException(
                        'Penolakan transaksi tidak diizinkan.'
                    );
                }

                return;
            }

            throw new AuthorizationException(
                'Perubahan status transaksi tidak diizinkan.'
            );
        });

        // Append-only.
        static::deleting(function (Model $model) {
            throw new AuthorizationException(
                'Transaksi tidak dapat dihapus permanen.'
            );
        });
    }
}
