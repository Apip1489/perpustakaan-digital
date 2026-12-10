<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('nomor_kartu_anggota', 50)->unique();
            $table->unsignedInteger('limit_pinjam_buku')->default(3);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamt'); // Mengikuti ejaan kolom pada README/SQL
            $table->string('no_telepon', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};