<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengembalian', 50)->unique();
            $table->foreignId('id_petugas')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_peminjaman')->constrained('peminjaman')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('waktu_pengembalian');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};