<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tenantId = DB::table('tenants')
            ->where('slug', 'masjid-al-ikhlas')
            ->value('id');

        if (!$tenantId) {
            $tenantId = DB::table('tenants')->insertGetId([
                'name' => 'Masjid Al-Ikhlas',
                'slug' => 'masjid-al-ikhlas',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $tables = [
            'users',
            'sumber_danas',
            'pemasukans',
            'pengeluarans',
            'inventories',
            'pemasukan_barangs',
            'kategori_pengeluarans',
            'laporan_keuangans',
        ];

        foreach ($tables as $tableName) {
            if (
                Schema::hasTable($tableName) &&
                Schema::hasColumn($tableName, 'tenant_id')
            ) {
                DB::table($tableName)
                    ->whereNull('tenant_id')
                    ->update(['tenant_id' => $tenantId]);
            }
        }

        // Tabel data masjid harus memiliki tenant_id.
        // users dibiarkan nullable agar Super Admin dapat bersifat global.
        $requiredTables = [
            'sumber_danas',
            'pemasukans',
            'pengeluarans',
            'inventories',
            'pemasukan_barangs',
            'kategori_pengeluarans',
            'laporan_keuangans',
        ];

        foreach ($requiredTables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')
                    ->nullable(false)
                    ->change();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'sumber_danas',
            'pemasukans',
            'pengeluarans',
            'inventories',
            'pemasukan_barangs',
            'kategori_pengeluarans',
            'laporan_keuangans',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')
                    ->nullable()
                    ->change();
            });
        }
    }
};