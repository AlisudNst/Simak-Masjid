<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemasukan_barangs', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->default(now());
            $table->foreignId('inventories_id')->constrained()->cascadeOnDelete();
            $table->decimal(column: 'jumlah_barang');
            $table->string('satuan')->default('pcs')->change();
            $table->foreignId('sumber_danas_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukan_barangs');
    }
};
