<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('daftar_poli')) {
            Schema::create('daftar_poli', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_pasien')->constrained('users');
                $table->foreignId('id_jadwal')->constrained('jadwal_periksa');
                $table->text('keluhan')->nullable();
                $table->unsignedInteger('no_antrian');
                $table->timestamps();
                $table->unique(['id_jadwal', 'no_antrian']);
            });

            return;
        }

        $hasKeluhan = Schema::hasColumn('daftar_poli', 'keluhan');
        $hasCreatedAt = Schema::hasColumn('daftar_poli', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('daftar_poli', 'updated_at');

        Schema::table('daftar_poli', function (Blueprint $table) use (
            $hasKeluhan,
            $hasCreatedAt,
            $hasUpdatedAt
        ) {
            if ($hasKeluhan) {
                $table->text('keluhan')->nullable()->change();
            } else {
                $table->text('keluhan')->nullable();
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
            ->where('migration', '2026_09_29_155632_create_daftar_poli_table')
            ->exists()) {
            return;
        }

        Schema::dropIfExists('daftar_poli');
    }
};