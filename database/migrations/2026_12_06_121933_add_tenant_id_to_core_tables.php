<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            if (Schema::hasColumn($tableName, 'tenant_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('tenant_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('tenants')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'laporan_keuangans',
            'kategori_pengeluarans',
            'pemasukan_barangs',
            'inventories',
            'pengeluarans',
            'pemasukans',
            'sumber_danas',
            'users',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            if (Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('tenant_id');
                });
            }
        }
    }
};