<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rak_buku', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rak', 30)->unique();
            $table->string('nama_rak', 100);
            $table->string('lokasi', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rak_buku');
    }
};
