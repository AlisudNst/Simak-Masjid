<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Unique key yang menjadi referensi composite foreign key.
        foreach ([
            'sumber_danas',
            'inventories',
            'kategori_pengeluarans',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->unique(
                    ['tenant_id', 'id'],
                    $tableName . '_tenant_id_id_unique'
                );
            });
        }

        // Pemasukan -> Sumber Dana.
        Schema::table('pemasukans', function (Blueprint $table) {
            $table->dropForeign('pemasukans_sumber_danas_id_foreign');

            $table->foreign(
                ['tenant_id', 'sumber_danas_id'],
                'pemasukans_tenant_source_fk'
            )
                ->references(['tenant_id', 'id'])
                ->on('sumber_danas')
                ->restrictOnDelete();
        });

        // Pengeluaran -> Kategori Pengeluaran.
        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->dropForeign(
                'pengeluarans_kategori_pengeluarans_id_foreign'
            );

            $table->foreign(
                ['tenant_id', 'kategori_pengeluarans_id'],
                'pengeluarans_tenant_category_fk'
            )
                ->references(['tenant_id', 'id'])
                ->on('kategori_pengeluarans')
                ->restrictOnDelete();
        });

        // Pemasukan Barang -> Inventory dan Sumber Dana.
        Schema::table('pemasukan_barangs', function (Blueprint $table) {
            $table->dropForeign(
                'pemasukan_barangs_inventories_id_foreign'
            );

            $table->dropForeign(
                'pemasukan_barangs_sumber_danas_id_foreign'
            );

            $table->foreign(
                ['tenant_id', 'inventories_id'],
                'pemasukan_barangs_tenant_inventory_fk'
            )
                ->references(['tenant_id', 'id'])
                ->on('inventories')
                ->restrictOnDelete();

            $table->foreign(
                ['tenant_id', 'sumber_danas_id'],
                'pemasukan_barangs_tenant_source_fk'
            )
                ->references(['tenant_id', 'id'])
                ->on('sumber_danas')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Saat rollback, lepaskan composite foreign key.
        Schema::table('pemasukans', function (Blueprint $table) {
            $table->dropForeign('pemasukans_tenant_source_fk');

            $table->foreign('sumber_danas_id')
                ->references('id')
                ->on('sumber_danas')
                ->cascadeOnDelete();
        });

        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->dropForeign('pengeluarans_tenant_category_fk');

            $table->foreign('kategori_pengeluarans_id')
                ->references('id')
                ->on('kategori_pengeluarans')
                ->cascadeOnDelete();
        });

        Schema::table('pemasukan_barangs', function (Blueprint $table) {
            $table->dropForeign('pemasukan_barangs_tenant_inventory_fk');
            $table->dropForeign('pemasukan_barangs_tenant_source_fk');

            $table->foreign('inventories_id')
                ->references('id')
                ->on('inventories')
                ->cascadeOnDelete();

            $table->foreign('sumber_danas_id')
                ->references('id')
                ->on('sumber_danas')
                ->cascadeOnDelete();
        });

        foreach ([
            'sumber_danas',
            'inventories',
            'kategori_pengeluarans',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropUnique(
                    $tableName . '_tenant_id_id_unique'
                );
            });
        }
    }
};