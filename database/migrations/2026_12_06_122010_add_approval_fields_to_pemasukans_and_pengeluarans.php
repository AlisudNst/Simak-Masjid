
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function addApprovalColumns(Blueprint $table): void
    {
        $table->enum('status', [
            'pending',
            'approved_admin',
            'approved_pengurus',
            'rejected',
        ])->default('pending')->index();

        $table->foreignId('created_by')
            ->nullable()
            ->constrained('users')
            ->restrictOnDelete();

        $table->foreignId('approved_by_admin')
            ->nullable()
            ->constrained('users')
            ->restrictOnDelete();

        $table->foreignId('approved_by_pengurus')
            ->nullable()
            ->constrained('users')
            ->restrictOnDelete();

        $table->string('bukti_transaksi')->nullable();

        $table->text('alasan_penolakan')->nullable();
    }

    public function up(): void
    {
        Schema::table('pemasukans', function (Blueprint $table) {
            $this->addApprovalColumns($table);
        });

        Schema::table('pengeluarans', function (Blueprint $table) {
            $this->addApprovalColumns($table);
        });
    }

    public function down(): void
    {
        foreach (['pemasukans', 'pengeluarans'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropIndex($tableName . '_status_index');

                $table->dropConstrainedForeignId('created_by');
                $table->dropConstrainedForeignId('approved_by_admin');
                $table->dropConstrainedForeignId('approved_by_pengurus');

                $table->dropColumn([
                    'status',
                    'bukti_transaksi',
                    'alasan_penolakan',
                ]);
            });
        }
    }
};
