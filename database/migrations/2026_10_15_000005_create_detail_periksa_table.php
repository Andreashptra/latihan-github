<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('detail_periksa')) {
            Schema::create('detail_periksa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_periksa')->constrained('periksa');
                $table->foreignId('id_obat')->constrained('obat');
                $table->timestamps();
                $table->unique(['id_periksa', 'id_obat']);
            });

            return;
        }

        $hasCreatedAt = Schema::hasColumn('detail_periksa', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('detail_periksa', 'updated_at');

        Schema::table('detail_periksa', function (Blueprint $table) use ($hasCreatedAt, $hasUpdatedAt) {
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
            ->where('migration', '2026_09_29_155635_create_detail_periksa_table')
            ->exists()) {
            return;
        }

        Schema::dropIfExists('detail_periksa');
    }
};