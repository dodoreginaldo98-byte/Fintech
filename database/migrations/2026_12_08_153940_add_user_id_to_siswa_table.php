<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('siswa', 'user_id')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('kelas_id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('siswa', 'user_id')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};