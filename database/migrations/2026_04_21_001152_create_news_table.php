<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
        
        // Kolom untuk Slug (URL ramah SEO, sesuai arahan di slide kategori)
        $table->string('slug')->unique();
        
        // Kolom untuk Isi Berita
        $table->text('content');
        
        // Kolom untuk Nama File Gambar (untuk memenuhi instruksi "Upload file")
        $table->string('image')->nullable();
        
        // Foreign Key ke tabel categories
        // Pastikan tabel 'categories' sudah dibuat sebelumnya
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
