<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_kategori', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_buku')->constrained('books')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_kategori')->constrained('categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->unique(['id_buku', 'id_kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_kategori');
    }
};