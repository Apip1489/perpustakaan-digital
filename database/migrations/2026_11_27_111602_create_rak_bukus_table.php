<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rak_buku', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rak', 50)->unique();
            $table->string('nama_rak', 150);
            $table->text('deskripsi_lokasi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rak_buku');
    }
};