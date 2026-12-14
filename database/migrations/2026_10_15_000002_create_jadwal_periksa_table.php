<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jadwal_periksa')) {
            Schema::create('jadwal_periksa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_dokter')->constrained('users')->cascadeOnDelete();
                $table->string('hari');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('status')->default('aktif');
                $table->timestamps();
            });

            return;
        }

        $hasStatus = Schema::hasColumn('jadwal_periksa', 'status');
        $hasCreatedAt = Schema::hasColumn('jadwal_periksa', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('jadwal_periksa', 'updated_at');

        Schema::table('jadwal_periksa', function (Blueprint $table) use (
            $hasStatus,
            $hasCreatedAt,
            $hasUpdatedAt
        ) {
            if (!$hasStatus) {
                $table->string('status')->default('aktif');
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
            ->where('migration', '2026_09_29_155631_create_jadwal_periksa_table')
            ->exists()) {
            return;
        }

        Schema::dropIfExists('jadwal_periksa');
    }
};