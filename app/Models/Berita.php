<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    // 1. FIX PLURALIZATION: Memberi tahu Laravel bahwa nama tabel di DB adalah 'berita' (tunggal)
    protected $table = 'berita'; 

    // 2. MASS ASSIGNMENT: Mengizinkan field diisi melalui formulir Filament
    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar_utama',
        'penulis',
        'tanggal_publikasi',
        'dilihat_count',
    ];
    
    // 3. CASTS: Memastikan kolom tanggal_publikasi ditangani sebagai objek tanggal
    protected $casts = [
        'tanggal_publikasi' => 'datetime',
    ];

    // 4. BOOT METHOD: Mengatur tanggal publikasi saat record dibuat
    protected static function boot()
    {
        parent::boot();

        // Saat record baru dibuat, set tanggal publikasi ke waktu sekarang
        static::creating(function ($model) {
            if (empty($model->tanggal_publikasi)) {
                $model->tanggal_publikasi = now();
            }
            // Tambahan: Pastikan dilihat_count diset ke 0 jika kosong
            if (empty($model->dilihat_count)) {
                $model->dilihat_count = 0;
            }
        });
    }
}