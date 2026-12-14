<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'id_poli')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('id_poli')->nullable()->constrained('poli')->nullOnDelete();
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

        if (Schema::hasColumn('users', 'id_poli')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('id_poli');
            });
        }
    }
};