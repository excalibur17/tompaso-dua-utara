<?php

// app/Models/ProfilDesa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    use HasFactory;
    
    // WAJIB: Memperbaiki masalah pluralization yang menyebabkan error 1146
    protected $table = 'profil_desa'; 
    
    // Kolom yang bisa diisi (minimal agar Filament bisa Save)
    protected $guarded = ['id']; // Gunakan guarded karena banyak kolom
    
    // Handler untuk data kosong (mencegah error di view jika tabel kosong)
    protected $attributes = [
        'sejarah_singkat' => '<p class="text-gray-500">Silakan isi data sejarah di Dashboard Admin.</p>',
        'luas_wilayah' => 0,
        'ketinggian_mdpl' => 0,
        'visi' => 'Visi belum ditetapkan.',
        'misi' => '<ul class="list-decimal pl-5"><li>Misi belum ditetapkan.</li></ul>',
        
        // --- KOLOM NAMA PERANGKAT (BARU) ---
        'nama_hukum_tua' => null,
        'nama_sekretaris_desa' => null,
        'nama_bpd' => null,
        'nama_kasie_pemerintahan' => null,
        'nama_kasie_pembangunan' => null,
        'nama_kaur_keuangan' => null,
        'nama_kaur_umum' => null,
        'nama_kepala_jaga_1' => null,
        'nama_kepala_jaga_2' => null,
        'nama_kepala_jaga_3' => null,
        'nama_meweteng_jaga_1' => null,
        'nama_meweteng_jaga_2' => null,
        'nama_meweteng_jaga_3' => null,

        // --- KOLOM FOTO PERANGKAT ---
        'foto_hukum_tua' => null,
        'foto_sekretaris_desa' => null,
        'foto_bpd' => null,
        'foto_kasie_pemerintahan' => null,
        'foto_kasie_pembangunan' => null,
        'foto_kaur_keuangan' => null,
        'foto_kaur_umum' => null,
        'foto_kepala_jaga_1' => null,
        'foto_kepala_jaga_2' => null,
        'foto_kepala_jaga_3' => null,
        'foto_meweteng_jaga_1' => null,
        'foto_meweteng_jaga_2' => null,
        'foto_meweteng_jaga_3' => null,
    ];
}
