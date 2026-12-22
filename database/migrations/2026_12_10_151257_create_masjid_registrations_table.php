<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_registrations', function (Blueprint $table) {
            $table->id();

            // Identitas masjid.
            $table->string('name');
            $table->text('alamat');
            $table->string('kontak', 50);
            $table->string('logo_path')->nullable();

            // Penanggung jawab pendaftaran.
            $table->string('nama_penanggung_jawab');
            $table->string('kontak_penanggung_jawab', 50);

            // Status verifikasi.
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending')->index();

            // Alasan penolakan atau catatan pemeriksaan.
            $table->text('alasan_penolakan')->nullable();

            // Super Admin yang memproses permohonan.
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            // Tenant baru setelah permohonan disetujui.
            $table->foreignId('tenant_id')
                ->nullable()
                ->unique()
                ->constrained('tenants')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_registrations');
    }
};