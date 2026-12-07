<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_biaya', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->decimal('nominal', 15, 2);
            $table->enum('tipe', ['bulanan', 'tahunan', 'sekali']);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_biaya');
    }
};