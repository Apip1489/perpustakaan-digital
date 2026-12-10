<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengembalian')->constrained('pengembalian')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_detailpeminjaman')->constrained('detail_peminjaman')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('status_penyelesaian', [
                'dikembalikan bagus',
                'dikembalikan rusak',
                'dinyatakan hilang',
            ]);
            $table->text('catatan_kondisi')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};