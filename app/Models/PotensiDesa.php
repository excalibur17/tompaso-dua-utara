<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotensiDesa extends Model
{
    use HasFactory;

    /**
     * Menentukan nama tabel yang digunakan (perbaikan pertama kita)
     */
    protected $table = 'potensi_desa';

    /**
     * INI ADALAH PERBAIKAN UTAMA UNTUK ERROR ANDA
     * * Memberi tahu Laravel kolom mana saja yang boleh diisi
     * menggunakan metode create().
     */
    protected $fillable = [
        'jenis_potensi',
        'nama_potensi',
        'keterangan',
    ];
}