<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PhpParser\Node\NullableType;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('isbn', 13)->unique()->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->text('sinopsis')->nullable();
            $table->string('cover_image')->nullable();
            $table->foreignId('publisher_id')->nullable()->constrained('publishers')->cascadeOnUpdate()->nullOnDelete();
            $table->string('edisi', 50)->nullable();
            $table->unsignedInteger('jumlah_halaman')->nullable();
            $table->string('bahasa', 50)->nullable();
            $table->unsignedInteger('stok_tersedia')->default(0);
            $table->unsignedInteger('total_stok')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};