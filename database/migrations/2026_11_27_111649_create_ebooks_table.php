<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_buku')->constrained('books')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('file_path');
            $table->enum('format_file', ['pdf', 'epub', 'mobi']);
            $table->string('ukuran_file', 50)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebooks');
    }
};