<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class TransactionApprovalService
{
    /**
     * Persetujuan tahap pertama oleh Admin Masjid.
     */
    public function approveByAdmin(Model $record): void
    {
        Gate::authorize('adminApprove', $record);

        $this->updateStatus(
            $record,
            'approved_admin',
            [
                'approved_by_admin' => auth()->id(),
            ]
        );
    }

    /**
     * Persetujuan final oleh Pengurus Berwenang.
     */
    public function approveByPengurus(Model $record): void
    {
        Gate::authorize('pengurusApprove', $record);

        $this->updateStatus(
            $record,
            'approved_pengurus',
            [
                'approved_by_pengurus' => auth()->id(),
                'alasan_penolakan' => null,
            ]
        );
    }

    /**
     * Penolakan transaksi oleh Pengurus Berwenang.
     */
    public function reject(
        Model $record,
        string $reason
    ): void {
        Gate::authorize('reject', $record);

        if (blank($reason)) {
            throw ValidationException::withMessages([
                'alasan_penolakan' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        $this->updateStatus(
            $record,
            'rejected',
            [
                'approved_by_pengurus' => auth()->id(),
                'alasan_penolakan' => trim($reason),
            ]
        );
    }

    /**
     * Memproses perubahan status dengan penguncian record.
     */
    private function updateStatus(
        Model $record,
        string $status,
        array $extraAttributes
    ): void {
        DB::transaction(function () use (
            $record,
            $status,
            $extraAttributes
        ) {
            // Mengambil ulang data dengan Global Scope tenant.
            $lockedRecord = $record->newQuery()
                ->whereKey($record->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa ulang izin setelah record dikunci.
            $ability = match ($status) {
                'approved_admin' => 'adminApprove',
                'approved_pengurus' => 'pengurusApprove',
                'rejected' => 'reject',
            };

            Gate::authorize($ability, $lockedRecord);

            if ($lockedRecord->status === $status) {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi sudah diproses.',
                ]);
            }

            $lockedRecord->forceFill(
                array_merge(
                    ['status' => $status],
                    $extraAttributes
                )
            );

            $lockedRecord->save();
        });
    }
}
