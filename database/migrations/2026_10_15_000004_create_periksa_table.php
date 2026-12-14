<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('periksa')) {
            Schema::create('periksa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_daftar_poli')->constrained('daftar_poli');
                $table->dateTime('tgl_periksa');
                $table->text('catatan')->nullable();
                $table->decimal('biaya_periksa', 12, 2);
                $table->timestamps();
            });

            return;
        }

        $hasBiayaPeriksa = Schema::hasColumn('periksa', 'biaya_periksa');
        $hasCreatedAt = Schema::hasColumn('periksa', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('periksa', 'updated_at');

        Schema::table('periksa', function (Blueprint $table) use (
            $hasBiayaPeriksa,
            $hasCreatedAt,
            $hasUpdatedAt
        ) {
            if ($hasBiayaPeriksa) {
                $table->decimal('biaya_periksa', 12, 2)->change();
            } else {
                $table->decimal('biaya_periksa', 12, 2);
            }

            if (!$hasCreatedAt) {
                $table->timestamp('created_at')->nullable();
            }

            if (!$hasUpdatedAt) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('migrations') && \Illuminate\Support\Facades\DB::table('migrations')
            ->where('migration', '2026_09_29_155633_create_periksa_table')
            ->exists()) {
            return;
        }

        Schema::dropIfExists('periksa');
    }
};