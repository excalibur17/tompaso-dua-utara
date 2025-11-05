<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apbdes extends Model
{
    use HasFactory;

    // FIX 1: Memperbaiki masalah pluralization Laravel
    protected $table = 'apbdes';

    // FIX 2: Mengizinkan semua field APBDes diisi (gunakan guarded)
    protected $guarded = ['id'];
    
    // FIX 3: Cast kolom JSON untuk grafik
    protected $casts = [
        'data_belanja_grafik' => 'array',
        'tahun_anggaran' => 'integer',
    ];
    
    // FIX 4: Mencegah error di View jika data kosong, DITAMBAH FIELD BARU
    protected $attributes = [
        'tahun_anggaran' => 2024,
        'total_pendapatan' => 0,
        'total_belanja' => 0,
        'surplus_defisit' => 0,
        'silpa' => 0,
        
        // KOLOM PENDAPATAN
        'total_pendapatan_transfer' => 0, // <-- FIELD BARU
        'sumber_dana_desa' => 0,
        'sumber_add' => 0,
        'sumber_pad' => 0,
        'sumber_bantuan_lain' => 0,
        
        // FIELD RINCIAN BELANJA (KODE 5)
        'belanja_pegawai' => 0,
        'belanja_barang_jasa' => 0,
        'belanja_modal' => 0,
        'belanja_tidak_terduga' => 0,
        
        // FIELD RINCIAN PEMBIAYAAN (KODE 6)
        'penyertaan_modal_desa' => 0,
        'sisa_lebih_pembiayaan' => 0,
        
        // DATA LAIN
        'data_belanja_grafik' => '{"pembangunan": 0, "pemerintahan": 0, "pemberdayaan": 0, "bencana": 0}'
    ];
}
