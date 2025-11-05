<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apbdes', function (Blueprint $table) {
            // KOLOM RINCIAN BELANJA (KODE 5)
            $table->bigInteger('belanja_pegawai')->default(0)->after('sumber_bantuan_lain');
            $table->bigInteger('belanja_barang_jasa')->default(0)->after('belanja_pegawai');
            $table->bigInteger('belanja_modal')->default(0)->after('belanja_barang_jasa');
            $table->bigInteger('belanja_tidak_terduga')->default(0)->after('belanja_modal');
            
            // KOLOM RINCIAN PEMBIAYAAN & HASIL AKHIR (KODE 6)
            $table->bigInteger('penyertaan_modal_desa')->default(0)->after('silpa');
            $table->bigInteger('sisa_lebih_pembiayaan')->default(0)->after('penyertaan_modal_desa');
        });
    }

    public function down(): void
    {
        Schema::table('apbdes', function (Blueprint $table) {
            $table->dropColumn([
                'belanja_pegawai', 
                'belanja_barang_jasa', 
                'belanja_modal', 
                'belanja_tidak_terduga', 
                'penyertaan_modal_desa', 
                'sisa_lebih_pembiayaan'
            ]);
        });
    }
};
