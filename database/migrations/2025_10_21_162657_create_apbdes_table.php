<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apbdes', function (Blueprint $table) {
            $table->id();
            
            // KOLOM UTAMA RINGKASAN (TERMASUK YANG HILANG)
            $table->integer('tahun_anggaran')->unique(); // <-- FIX UTAMA
            $table->bigInteger('total_pendapatan')->default(0);
            $table->bigInteger('total_belanja')->default(0);
            $table->bigInteger('surplus_defisit')->default(0);
            $table->bigInteger('silpa')->default(0);

            // KOLOM RINCIAN SUMBER PENDAPATAN
            $table->bigInteger('sumber_dana_desa')->default(0); 
            $table->bigInteger('sumber_add')->default(0); 
            $table->bigInteger('sumber_pad')->default(0); 
            $table->bigInteger('sumber_bantuan_lain')->default(0); 
            
            // Kolom JSON untuk data rinci Belanja (untuk grafik)
            $table->json('data_belanja_grafik')->nullable(); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apbdes');
    }
};