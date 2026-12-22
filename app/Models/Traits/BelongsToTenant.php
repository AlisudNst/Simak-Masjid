<?php

namespace App\Models\Traits;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Services\TenantContext;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        // Mengaktifkan pembatasan query otomatis.
        static::addGlobalScope(new TenantScope());

        // Otomatis mengisi tenant saat membuat data.
        static::creating(function ($model) {
            $tenantId = app(TenantContext::class)->requireId();

            if (
                $model->tenant_id !== null &&
                (int) $model->tenant_id !== $tenantId
            ) {
                throw new AuthorizationException(
                    'Tidak boleh membuat data untuk tenant lain.'
                );
            }

            $model->tenant_id = $tenantId;
        });

        // Mencegah pemindahan data ke tenant lain.
        static::updating(function ($model) {
            $tenantId = app(TenantContext::class)->requireId();

            if (
                (int) $model->getOriginal('tenant_id') !== $tenantId ||
                $model->isDirty('tenant_id')
            ) {
                throw new AuthorizationException(
                    'Tenant data tidak boleh diubah.'
                );
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}