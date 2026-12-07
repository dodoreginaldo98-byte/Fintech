<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tagihan', 50)->unique();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('jenis_biaya_id')->constrained('jenis_biaya')->restrictOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->string('periode', 20); // Contoh: 2026-12 atau 2026/2027
            $table->decimal('jumlah', 15, 2);
            $table->date('jatuh_tempo');
            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas'])->default('belum_bayar');
            $table->timestamps();
            $table->softDeletes();

            // Mencegah duplikasi tagihan untuk siswa, jenis biaya, dan periode yang sama
            $table->unique(['siswa_id', 'jenis_biaya_id', 'periode'], 'tagihan_unik_per_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};