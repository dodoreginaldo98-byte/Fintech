<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_keuangan_id')->constrained('transaksi_keuangan')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('path');
            $table->string('tipe_file', 50);
            $table->unsignedBigInteger('ukuran'); // dalam byte
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_transaksi');
    }
};