<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations (Membuat tabel lengkap).
     */
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            
            // KOLOM DASAR
            $table->string('judul'); // Kolom yang dicari oleh migrasi penambahan kolom
            
            // KOLOM DINAMIS (Konten dan Metadata)
            $table->string('slug')->unique(); // Untuk URL
            $table->text('ringkasan')->nullable(); // Untuk tampilan index
            $table->longText('konten'); // Konten utama artikel
            $table->string('gambar_utama')->nullable(); // Path gambar
            $table->string('penulis')->default('Admin Tompaso');
            $table->integer('dilihat_count')->default(0);
            $table->timestamp('tanggal_publikasi')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations (Menghapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};