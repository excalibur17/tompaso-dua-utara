<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class DataPenduduk extends Model
    {
        use HasFactory;

        // Wajib: Menghilangkan masalah pluralization Laravel
        protected $table = 'data_penduduk';

        // Kolom yang bisa diisi
        protected $fillable = [
            'tahun_data',
            'total_penduduk',
            'kepala_keluarga',
            'pria',
            'wanita',
            'data_rinci' // Kolom JSON untuk data kompleks
        ];

        // Casts: Memberi tahu Laravel bahwa 'data_rinci' adalah array/object JSON
        protected $casts = [
            'data_rinci' => 'array', // Ini sudah benar dan akan menangani konversi
        ];

        // Default attributes (TANPA data_rinci)
        protected $attributes = [
            'total_penduduk' => 0,
            'kepala_keluarga' => 0,
            'pria' => 0,
            'wanita' => 0,
            'tahun_data' => 2024, // Atau gunakan date('Y')
            // 'data_rinci' => [...] // Baris ini DIHAPUS TOTAL
        ];
    }
    

