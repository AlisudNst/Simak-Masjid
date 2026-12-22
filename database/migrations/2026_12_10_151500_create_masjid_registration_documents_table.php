<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_registration_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('masjid_registration_id')
                ->constrained('masjid_registrations')
                ->restrictOnDelete();

            $table->enum('jenis_dokumen', [
                'surat_keterangan',
                'foto_masjid',
                'sk_pengurus',
                'dokumen_pendukung',
            ]);

            $table->string('file_path');

            $table->string('nama_file_asli')->nullable();

            $table->string('mime_type', 100)->nullable();

            $table->unsignedBigInteger('ukuran_file')->nullable();

            $table->timestamps();

            $table->index([
                'masjid_registration_id',
                'jenis_dokumen',
            ], 'registration_documents_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_registration_documents');
    }
};