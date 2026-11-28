<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengembalian_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengembalian')->constrained('pengembalian')->cascadeOnDelete();
            $table->foreignId('id_peminjaman_detail')->constrained('peminjaman_detail')->restrictOnDelete();
            $table->foreignId('id_buku')->constrained('buku')->restrictOnDelete();
            $table->integer('jumlah')->default(1);
            $table->integer('terlambat_hari')->default(0);
            $table->integer('denda')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian_detail');
    }
};
