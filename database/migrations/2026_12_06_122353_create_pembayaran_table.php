<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembayaran', 50)->unique();
            $table->foreignId('tagihan_id')->constrained('tagihan')->cascadeOnDelete();
            $table->decimal('jumlah_bayar', 15, 2);
            $table->enum('metode', ['tunai', 'qris', 'va', 'ewallet']);
            $table->string('kode_referensi', 100)->nullable();
            $table->dateTime('tanggal_bayar');
            $table->enum('status', ['pending', 'berhasil', 'gagal'])->default('pending');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};