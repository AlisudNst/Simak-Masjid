<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Inventory;
use App\Services\TenantContext;

class PublicInventoryController extends Controller
{
    public function index(
        Tenant $tenant,
        TenantContext $context
    ) {
        abort_unless($tenant->is_active, 404);

        // Mengaktifkan tenant sesuai masjid yang dipilih.
        $context->set($tenant->id);

        // Mengambil seluruh inventaris masjid.
        $inventories = Inventory::query()
            ->select([
                'id',
                'nama_barang',
                'jumlah',
                'satuan',
                'created_at',
                'updated_at',
            ])
            ->orderBy('nama_barang')
            ->paginate(20);

        return view('public.masjid.inventaris', compact(
            'tenant',
            'inventories'
        ));
    }
}