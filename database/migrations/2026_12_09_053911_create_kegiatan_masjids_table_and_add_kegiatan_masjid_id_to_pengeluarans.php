<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_masjids', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->restrictOnDelete();

            $table->string('nama_kegiatan');
            $table->text('deskripsi')->nullable();

            $table->dateTime('mulai_pada');
            $table->dateTime('selesai_pada')->nullable();

            $table->string('lokasi')->nullable();

            $table->enum('status', [
                'draft',
                'published',
            ])->default('draft')->index();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            // Dibutuhkan untuk foreign key gabungan lintas tenant.
            $table->unique(
                ['tenant_id', 'id'],
                'kegiatan_masjids_tenant_id_id_unique'
            );

            $table->index(
                ['tenant_id', 'mulai_pada'],
                'kegiatan_masjids_tenant_mulai_index'
            );
        });

        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->foreignId('kegiatan_masjid_id')
                ->nullable()
                ->after('kategori_pengeluarans_id');

            $table->foreign(
                ['tenant_id', 'kegiatan_masjid_id'],
                'pengeluarans_tenant_kegiatan_fk'
            )
                ->references(['tenant_id', 'id'])
                ->on('kegiatan_masjids')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->dropForeign('pengeluarans_tenant_kegiatan_fk');
            $table->dropColumn('kegiatan_masjid_id');
        });

        Schema::dropIfExists('kegiatan_masjids');
    }
};