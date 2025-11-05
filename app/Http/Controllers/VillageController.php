<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita; 
use App\Models\ProfilDesa; 
use App\Models\DataPenduduk; 
use App\Models\PotensiDesa; 
use App\Models\Apbdes; 
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Log; // Digunakan untuk debug

class VillageController extends Controller 
{
    /**
     * Menampilkan halaman Dashboard utama secara dinamis.
     * Mengambil data penduduk tahun terbaru dan 4 perangkat desa utama.
     */
    public function showDashboard()
    {
        // Ambil data demografi tahun terbaru
        $penduduk = DataPenduduk::orderBy('tahun_data', 'desc')->first();
        
        // Jika data kosong, kirim objek kosong dengan data default
        if (!$penduduk) {
            $penduduk = new DataPenduduk([
                'total_penduduk' => 0,
                'kepala_keluarga' => 0,
                'pria' => 0,
                'wanita' => 0,
                'tahun_data' => date('Y'),
                // data_rinci dikosongkan karena tidak digunakan di dashboard
            ]);
            Log::info('Dashboard loaded with dummy data as no DataPenduduk entry was found.');
        }

        // ⚡️ TAMBAHAN: Ambil Data Profil Desa untuk Perangkat
        $profil = ProfilDesa::first();
        
        // ⚡️ EKSTRAK 4 PERANGKAT UTAMA UNTUK DASHBOARD
        $perangkatDataDashboard = [];
        if ($profil) {
            $perangkatDataDashboard = [
                // HUKUM TUA
                [
                    'name' => $profil->nama_hukum_tua ?? 'NAMA HUKUM TUA',
                    'role' => 'Hukum Tua',
                    'photo_path' => $profil->foto_hukum_tua ?? 'kades.jpg'
                ],
                // SEKRETARIS DESA
                [
                    'name' => $profil->nama_sekretaris_desa ?? 'NAMA SEKRETARIS DESA',
                    'role' => 'Sekertaris Desa',
                    'photo_path' => $profil->foto_sekretaris_desa ?? 'sekdes_placeholder.png'
                ],
                // BPD (Asumsi ini adalah nama field di model ProfilDesa)
                [
                    'name' => $profil->nama_bpd ?? 'NAMA BDP',
                    'role' => 'BDP',
                    'photo_path' => $profil->foto_bpd ?? 'bdp_placeholder.png'
                ],
                // KAUR KEUANGAN
                [
                    'name' => $profil->nama_kaur_keuangan ?? 'NAMA KAUR KEUANGAN',
                    'role' => 'Kaur Keuangan',
                    'photo_path' => $profil->foto_kaur_keuangan ?? 'kaurkeu_placeholder.png'
                ],
            ];
        }

        // Mengirim data menggunakan variabel 'penduduk' dan 'perangkatDataDashboard'
        return view('dashboard', compact('penduduk', 'perangkatDataDashboard')); 
    }
    
    /**
     * Menampilkan halaman profil desa secara dinamis.
     */
    public function showProfile() 
    {
        $profil = ProfilDesa::first(); 
        if (!$profil) {
            $profil = new ProfilDesa(); 
        }
        return view('profil-desa', compact('profil')); 
    }
    
    /**
     * Menampilkan halaman data penduduk secara dinamis.
     */
    public function showPopulation()
    {
        $penduduk = DataPenduduk::orderBy('tahun_data', 'desc')->first();
        if (!$penduduk) {
            $penduduk = new DataPenduduk([
                'total_penduduk' => 0,
                'kepala_keluarga' => 0,
                'pria' => 0,
                'wanita' => 0,
                'tahun_data' => date('Y'),
                // Memberikan nilai default yang lebih komprehensif agar view tidak error
                'data_rinci' => ['pekerjaan' => [], 'pendidikan' => [], 'agama' => [], 'wilayah' => [], 'komposisi_usia' => []]
            ]);
        }
        return view('penduduk', compact('penduduk')); 
    }
    
    /**
     * Menampilkan halaman APB Desa secara dinamis.
     */
    public function showApd()
    {
        $apbdes = Apbdes::orderBy('tahun_anggaran', 'desc')->first();
        if (!$apbdes) {
            $apbdes = new Apbdes();
        }
        $rincianBelanja = $apbdes->data_rinci['belanja'] ?? []; 
        return view('apb', compact('apbdes', 'rincianBelanja')); 
    }
    
    /**
     * Menampilkan halaman potensi desa secara dinamis.
     */
    public function showPotensi()
    {
        $potensi = PotensiDesa::all()->groupBy('jenis_potensi');
        return view('potensi', compact('potensi')); 
    }

    /**
     * Menampilkan halaman daftar berita secara dinamis.
     */
    public function showBerita()
    {
        $berita = Berita::orderBy('tanggal_publikasi', 'desc')->paginate(9); 
        return view('berita-desa', compact('berita')); 
    }

    /**
     * Menampilkan detail satu artikel berita berdasarkan slug.
     */
    public function showDetailBerita(string $slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        $berita->increment('dilihat_count'); 
        return view('berita-detail', compact('berita'));
    }
}
