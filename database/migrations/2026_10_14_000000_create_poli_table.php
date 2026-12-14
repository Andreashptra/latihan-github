<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('poli')) {
            Schema::create('poli', function (Blueprint $table) {
                $table->id();
                $table->string('nama_poli');
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });

            return;
        }

        $hasNamaPoli = Schema::hasColumn('poli', 'nama_poli');
        $hasKeterangan = Schema::hasColumn('poli', 'keterangan');
        $hasCreatedAt = Schema::hasColumn('poli', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('poli', 'updated_at');

        Schema::table('poli', function (Blueprint $table) use (
            $hasNamaPoli,
            $hasKeterangan,
            $hasCreatedAt,
            $hasUpdatedAt
        ) {
            if (!$hasNamaPoli) {
                $table->string('nama_poli');
            }

            if (!$hasKeterangan) {
                $table->text('keterangan')->nullable();
            }

            if (!$hasCreatedAt) {
                $table->timestamp('created_at')->nullable();
            }

            if (!$hasUpdatedAt) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        if ($hasNamaPoli) {
            Schema::table('poli', function (Blueprint $table) {
                $table->string('nama_poli', 255)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('migrations') && \Illuminate\Support\Facades\DB::table('migrations')
            ->where('migration', '2026_09_29_155621_create_poli_table')
            ->exists()) {
            return;
        }

        Schema::dropIfExists('poli');
    }
};