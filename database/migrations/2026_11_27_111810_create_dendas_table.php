<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_detail_pengembalian')->constrained('detail_pengembalian')->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('jenis_denda', ['terlambat', 'rusak', 'hilang']);
            $table->decimal('jumlah_denda', 12, 2)->default(0);
            $table->decimal('jumlah_dibayar', 12, 2)->default(0);
            $table->enum('status_pembayaran', ['belum lunas', 'sebagian', 'lunas'])->default('belum lunas');
            $table->dateTime('tgl_pembayaran')->nullable();
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};