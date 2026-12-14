<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasName = Schema::hasColumn('users', 'name');
        $hasNama = Schema::hasColumn('users', 'nama');
        $hasRole = Schema::hasColumn('users', 'role');
        $hasAlamat = Schema::hasColumn('users', 'alamat');
        $hasNoKtp = Schema::hasColumn('users', 'no_ktp');
        $hasNoHp = Schema::hasColumn('users', 'no_hp');
        $hasNoRm = Schema::hasColumn('users', 'no_rm');
        $hasCreatedAt = Schema::hasColumn('users', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('users', 'updated_at');

        Schema::table('users', function (Blueprint $table) use (
            $hasName,
            $hasNama,
            $hasRole,
            $hasAlamat,
            $hasNoKtp,
            $hasNoHp,
            $hasNoRm,
            $hasCreatedAt,
            $hasUpdatedAt
        ) {
            if ($hasName && $hasNama) {
                $table->dropColumn('name');
            } elseif ($hasName) {
                $table->renameColumn('name', 'nama');
            } elseif (!$hasNama) {
                $table->string('nama');
            }

            if (!$hasRole) {
                $table->string('role')->default('pasien');
            }

            if (!$hasAlamat) {
                $table->text('alamat')->nullable();
            }

            if (!$hasNoKtp) {
                $table->string('no_ktp')->nullable()->unique();
            }

            if (!$hasNoHp) {
                $table->string('no_hp')->nullable();
            }

            if (!$hasNoRm) {
                $table->string('no_rm')->nullable()->unique();
            }

            if (!$hasCreatedAt) {
                $table->timestamp('created_at')->nullable();
            }

            if (!$hasUpdatedAt) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        if (Schema::hasColumn('users', 'nama')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nama', 255)->change();
            });
        }

        if (Schema::hasColumn('users', 'alamat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('alamat')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('migrations') && \Illuminate\Support\Facades\DB::table('migrations')
            ->where('migration', '2026_09_29_155635_add_id_poli_to_user_table')
            ->exists()) {
            return;
        }

        $hasName = Schema::hasColumn('users', 'name');

        Schema::table('users', function (Blueprint $table) use ($hasName) {
            $table->dropUnique(['no_ktp']);
            $table->dropUnique(['no_rm']);
            $table->dropColumn(['alamat', 'no_ktp', 'no_hp', 'no_rm']);

            if (!$hasName) {
                $table->string('name')->nullable();
            }
        });
    }
};