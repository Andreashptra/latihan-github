<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('obat')) {
            Schema::create('obat', function (Blueprint $table) {
                $table->id();
                $table->string('nama_obat');
                $table->string('kemasan', 100);
                $table->decimal('harga', 12, 2);
                $table->timestamps();
            });

            return;
        }

        $hasNamaObat = Schema::hasColumn('obat', 'nama_obat');
        $hasKemasan = Schema::hasColumn('obat', 'kemasan');
        $hasHarga = Schema::hasColumn('obat', 'harga');
        $hasCreatedAt = Schema::hasColumn('obat', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('obat', 'updated_at');

        Schema::table('obat', function (Blueprint $table) use (
            $hasNamaObat,
            $hasKemasan,
            $hasHarga,
            $hasCreatedAt,
            $hasUpdatedAt
        ) {
            if (!$hasNamaObat) {
                $table->string('nama_obat');
            }

            if (!$hasKemasan) {
                $table->string('kemasan', 100);
            }

            if (!$hasHarga) {
                $table->decimal('harga', 12, 2);
            } else {
                $table->decimal('harga', 12, 2)->change();
            }

            if (!$hasCreatedAt) {
                $table->timestamp('created_at')->nullable();
            }

            if (!$hasUpdatedAt) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        if ($hasNamaObat) {
            Schema::table('obat', function (Blueprint $table) {
                $table->string('nama_obat', 255)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('migrations') && \Illuminate\Support\Facades\DB::table('migrations')
            ->where('migration', '2026_09_29_155632_create_obat_table')
            ->exists()) {
            return;
        }

        Schema::dropIfExists('obat');
    }
};