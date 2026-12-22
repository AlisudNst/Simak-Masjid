<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_registration_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('masjid_registration_id')
                ->constrained('masjid_registrations')
                ->restrictOnDelete();

            $table->string('name');

            // Email harus unik di antara seluruh akun pendaftaran.
            $table->string('email')->index();

            // Hanya menyimpan hasil Hash::make(), bukan password asli.
            $table->string('password_hash')->nullable();

            $table->string('role', 50);

            $table->timestamps();

            $table->unique(
                ['masjid_registration_id', 'role'],
                'registration_accounts_role_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_registration_accounts');
    }
};