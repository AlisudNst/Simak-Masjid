<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TransactionAuditObserver
{
    /**
     * Field transaksi yang boleh dicatat.
     * Path file tidak pernah disimpan ke audit log.
     */
    private const AUDITED_FIELDS = [
        'tanggal',
        'nominal',
        'jumlah',
        'sumber_danas_id',
        'kategori_pengeluarans_id',
        'keterangan',
        'status',
        'created_by',
        'approved_by_admin',
        'approved_by_pengurus',
        'alasan_penolakan',
        'bukti_transaksi',
    ];

    /**
     * Mengamankan nilai sebelum masuk ke audit log.
     */
    private function safeValue(string $field, mixed $value): mixed
    {
        if ($field === 'bukti_transaksi') {
            return filled($value)
                ? 'Bukti transaksi tersedia'
                : null;
        }

        return $value;
    }

    /**
     * Membuat catatan audit.
     */
    private function writeLog(
        Model $model,
        string $action,
        array $details = []
    ): void {

        if (!$model->tenant_id) {
            return;
        }

        DB::table('audit_logs')->insert([
            'tenant_id' => $model->tenant_id,

            'user_id' => auth()->id()
                ?? $model->created_by,

            'entitas' => class_basename($model),

            'aksi' => $action,

            'deskripsi' => json_encode(
                $details,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            ),

            'created_at' => now(),
        ]);
    }

    /**
     * Mencatat transaksi baru.
     */
    public function created(Model $model): void
    {
        $data = [];

        foreach (self::AUDITED_FIELDS as $field) {
            if (array_key_exists(
                $field,
                $model->getAttributes()
            )) {
                $data[$field] = $this->safeValue(
                    $field,
                    $model->getAttribute($field)
                );
            }
        }

        $this->writeLog(
            $model,
            'create',
            [
                'record_id' => $model->getKey(),
                'data' => $data,
            ]
        );
    }

    /**
     * Mencatat perubahan transaksi.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        $details = [];

        foreach (self::AUDITED_FIELDS as $field) {

            if (!array_key_exists($field, $changes)) {
                continue;
            }

            $details[$field] = [
                'sebelum' => $this->safeValue(
                    $field,
                    $model->getRawOriginal($field)
                ),

                'sesudah' => $this->safeValue(
                    $field,
                    $model->getAttribute($field)
                ),
            ];
        }

        if (empty($details)) {
            return;
        }

        $this->writeLog(
            $model,
            'update',
            [
                'record_id' => $model->getKey(),
                'perubahan' => $details,
            ]
        );
    }

    /**
     * Mencatat penghapusan apabila event ini benar-benar terjadi.
     */
    public function deleted(Model $model): void
    {
        $this->writeLog(
            $model,
            'delete',
            [
                'record_id' => $model->getKey(),
                'status_terakhir' => $model->status,
            ]
        );
    }
}
