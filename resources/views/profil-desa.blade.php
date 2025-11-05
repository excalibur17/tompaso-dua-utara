@extends('layouts.main')

{{-- Menambahkan class ke tag <body> untuk memastikan header solid --}}
@section('bodyClass', 'is-solid-header')

{{-- Mengisi section 'title' di layout main untuk judul halaman --}}
@section('title', 'Profil Desa Tompaso Dua Utara')

{{-- START: Custom Styles Khusus Profil (TELAH DIPERBARUI UNTUK RESPONSIVITAS VISI MISI) --}}
<style>
    /* Utility colors (sesuaikan dengan warna utama desa Anda) */
    :root {
        --color-primary: #047857; /* Hijau Utama */
        --color-accent: #2b7a4b; 
        --color-text-dark: #1f2937;
        --color-text-muted: #6b7280;
        --color-bg-light: #f9fafb;
        /* WARNA HIJAU SPESIFIK DARI GAMBAR YANG LEBIH KUAT */
        --color-gambar-hijau-kuat: #1E8449; /* Hijau yang lebih kuat dan solid */
    }

    .section { padding: 50px 0; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1rem; }
    
    /* Card Styling */
    .profile-card {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        padding: 2rem;
        border: 1px solid #e5e7eb;
        margin-bottom: 2rem;
    }
    
    /* Visi Misi Specific Styling */
    .visi-misi-grid {
        display: grid;
        grid-template-columns: 1fr; /* Default: 1 kolom untuk Mobile */
        gap: 1.5rem; /* DIUBAH: Menggunakan 1.5rem untuk konsistensi */
        margin-top: 1.5rem;
    }
    
    /* PERBAIKAN RESPONSIVITAS: 2 kolom untuk tablet ke atas */
    @media (min-width: 768px) { 
        .visi-misi-grid {
            grid-template-columns: 1fr 1fr; 
        }
    }

    .vm-item {
        background-color: #ffffff;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        border: 1px solid #f3f4f6;
    }
    .vm-item h3 {
        color: var(--color-accent);
        font-weight: 700;
        font-size: 1.6rem;
        margin-bottom: 1rem;
        text-align: center;
    }
    .vm-item p, .vm-item ul {
        line-height: 1.8;
        color: var(--color-text-dark);
        text-align: center;
    }
    .vm-item ul {
        list-style: decimal inside;
        padding-left: 0;
        text-align: left;
    }
    .vm-item ul li {
        margin-bottom: 0.5rem;
        padding-left: 0.5rem;
    }

    /* Bagan Desa (Struktur Organisasi) Styling */
    .bagan-container {
        overflow-x: auto; 
        max-width: 100%;
        text-align: center;
        background-color: #ffffff;
        padding: 1.5rem;
    }
    .bagan-container img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    
    /* Sejarah Section Styling */
    .sejarah-content {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }
    @media (min-width: 768px) {
        .sejarah-content {
            flex-direction: row;
        }
        .sejarah-content > div {
            flex: 1;
        }
    }
    .sejarah-image {
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .sejarah-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* FOTO PERANGKAT DESA STYLING (KOTAK & HOVER EFEK) */
    .perangkat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
        text-align: center;
    }
    .perangkat-item {
        background: white;
        padding: 0.75rem;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e5e7eb;
        transition: transform 0.3s ease-out, box-shadow 0.3s ease-out;
        cursor: default;
        overflow: hidden; 
    }
    .perangkat-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .perangkat-photo-wrapper {
        width: 100%;
        height: 200px; 
        margin-bottom: 0.75rem;
        border-radius: 6px;
        overflow: hidden;
        border: 2px solid var(--color-primary);
        padding: 2px;
    }
    .perangkat-photo-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
        border-radius: 4px;
    }
    .perangkat-item:hover .perangkat-photo-wrapper img {
        transform: scale(1.05);
    }
    
    .perangkat-item h4 {
        font-weight: 700;
        color: var(--color-text-dark);
        margin-bottom: 0.1rem;
        font-size: 1rem;
    }
    .perangkat-item p {
        font-size: 0.8rem;
        color: var(--color-text-muted);
        font-weight: 500;
    }


    /* Peta dan Geografis Styling */
    .peta-geografis-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    @media (min-width: 900px) {
        .peta-geografis-grid {
            grid-template-columns: 1fr 1.5fr; 
        }
    }
    .geografis-details table {
        width: 100%;
        border-collapse: collapse;
    }
    .geografis-details table td {
        padding: 0.75rem 0;
        border-bottom: 1px dashed #e5e7eb;
    }
    .geografis-details table tr:last-child td {
        border-bottom: none;
    }
    .geografis-details table td:first-child {
        font-weight: 600;
        color: var(--color-primary);
    }
</style>
{{-- END: Custom Styles Khusus Profil --}}


@section('content')

    @php
     // Function helper untuk menampilkan gambar atau placeholder
        $displayPerangkatPhoto = function ($photo_field, $name_field, $position) use ($profil) {
            
            // 1. Ambil Nama dari database dengan pengecekan null
            $name = $profil?->$name_field ?? 'NAMA PERANGKAT';
            
            // 2. Ambil URL Foto dari database dengan pengecekan null
            $photoPath = $profil?->$photo_field;
            $photoUrl = $photoPath 
                                 ? asset('storage/' . $photoPath) 
                                 // Placeholder menggunakan inisial nama dan jabatan
                                 : '[https://placehold.co/400x400/90EE90/047857?text=](https://placehold.co/400x400/90EE90/047857?text=)' . urlencode(substr($name, 0, 1) . substr($position, 0, 1));
            
            return '
                <div class="perangkat-item" data-name="' . $name . '" data-position="' . $position . '">
                    <div class="perangkat-photo-wrapper">
                        <img src="' . $photoUrl . '" alt="Foto ' . $name . '">
                    </div>
                    <h4>' . $name . '</h4>
                    <p>' . $position . '</p>
                </div>
            ';
        };

        // DATA STRUKTUR ORGANISASI: 
        $struktur = [
            ['photo_field' => 'foto_hukum_tua', 'name_field' => 'nama_hukum_tua', 'position' => 'HUKUM TUA'],
            ['photo_field' => 'foto_sekretaris_desa', 'name_field' => 'nama_sekretaris_desa', 'position' => 'SEKRETARIS DESA'],
            ['photo_field' => 'foto_bpd', 'name_field' => 'nama_bpd', 'position' => 'BPD'],
            
            // KASIE
            ['photo_field' => 'foto_kasie_pemerintahan', 'name_field' => 'nama_kasie_pemerintahan', 'position' => 'KASIE PEMERINTAHAN'],
            ['photo_field' => 'foto_kasie_pembangunan', 'name_field' => 'nama_kasie_pembangunan', 'position' => 'KASIE PEMBANGUNAN'],
            
            // KAUR
            ['photo_field' => 'foto_kaur_keuangan', 'name_field' => 'nama_kaur_keuangan', 'position' => 'KAUR KEUANGAN'],
            ['photo_field' => 'foto_kaur_umum', 'name_field' => 'nama_kaur_umum', 'position' => 'KAUR UMUM'],

            // KEPALA JAGA
            ['photo_field' => 'foto_kepala_jaga_1', 'name_field' => 'nama_kepala_jaga_1', 'position' => 'KEPALA JAGA I'],
            ['photo_field' => 'foto_kepala_jaga_2', 'name_field' => 'nama_kepala_jaga_2', 'position' => 'KEPALA JAGA II'],
            ['photo_field' => 'foto_kepala_jaga_3', 'name_field' => 'nama_kepala_jaga_3', 'position' => 'KEPALA JAGA III'],

            // MEWETENG JAGA
            ['photo_field' => 'foto_meweteng_jaga_1', 'name_field' => 'nama_meweteng_jaga_1', 'position' => 'MEWETENG JAGA I'],
            ['photo_field' => 'foto_meweteng_jaga_2', 'name_field' => 'nama_meweteng_jaga_2', 'position' => 'MEWETENG JAGA II'],
            ['photo_field' => 'foto_meweteng_jaga_3', 'name_field' => 'nama_meweteng_jaga_3', 'position' => 'MEWETENG JAGA III'],
        ];

    @endphp

    {{-- 1. VISI DAN MISI (URUTAN PERTAMA) --}}
    <section id="visimisi" class="section">
        <div class="container">
            <div class="profile-card">
                <div class="visi-misi-grid">
                    {{-- Visi --}}
                    <div class="vm-item">
                        <h3>Visi</h3>
                        {{-- Menggunakan null coalescing untuk Visi --}}
                        <p class="italic">{!! $profil->visi ?? 'Visi desa belum diisi.' !!}</p> 
                    </div>
                    
                    {{-- Misi --}}
                    <div class="vm-item">
                        <h3>Misi</h3>
                        {{-- Menggunakan null coalescing untuk Misi --}}
                        <div class="prose max-w-none text-left">
                            {!! $profil->misi ?? 'Misi desa belum diisi.' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    {{-- 2. BAGAN/STRUKTUR DESA (BACKGROUND HIJAU DENGAN !IMPORTANT & TEKS PUTIH) --}}
    <section 
        id="bagan" 
        class="section" 
        style="background-color: var(--color-gambar-hijau-kuat) !important;">
        <div class="container">
            <h2 class="text-3xl font-extrabold mb-4 text-center" style="color:#FFFFFF !important;">Bagan Organisasi Desa</h2> {{-- Judul jadi putih --}}
            <p class="muted text-center mb-8" style="color:#FFFFFF !important;">Struktur Organisasi Tata Kerja Pemerintah Desa Tompaso Dua Utara.</p> {{-- Deskripsi jadi putih --}}
            
            <div class="profile-card bagan-container">
                {{-- Menggunakan gambar contoh Bagan Desa --}}
                <img src="{{ asset('STOK.jpg') }}" alt="Struktur Organisasi Desa" />
            </div>
        </div>
    </section>

    {{-- 3. FOTO PERANGKAT DESA (URUTAN KETIGA) --}}
    <section id="perangkat-desa" class="section">
        <div class="container">
            <h2 class="text-3xl font-extrabold mb-8 text-center" style="color:var(--color-primary);">Foto Perangkat Desa</h2>
            
            <div class="perangkat-grid profile-card">
                {{-- Loop untuk menampilkan semua perangkat --}}
                @foreach ($struktur as $item)
                    {!! $displayPerangkatPhoto($item['photo_field'], $item['name_field'], $item['position']) !!}
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. SEJARAH SINGKAT DESA (BACKGROUND HIJAU DENGAN !IMPORTANT & TEKS PUTIH) --}}
    <section 
        id="sejarah" 
        class="section" 
        style="background-color: var(--color-gambar-hijau-kuat) !important;">
        <div class="container">
            <h2 class="text-3xl font-extrabold mb-8 text-center" style="color:#FFFFFF !important;">Sejarah Singkat Desa</h2> {{-- Judul jadi putih --}}
            <div class="profile-card sejarah-content">
                
                <div class="sejarah-image">
                    <img src="{{ asset('pemandangan.png') }}" alt="Pemandangan khas desa" />
                </div>
                
                <div class="sejarah-text">
                    {{-- Menggunakan null coalescing untuk Sejarah --}}
                    <div class="text-lg leading-relaxed" style="color:#1a1919 !important;"> {{-- Deskripsi jadi putih --}}
                        {!! $profil->sejarah_singkat ?? 'Desa Tompaso Dua Utara merupakan salah satu desa yang terletak di Kecamatan Tompaso Barat, Kabupaten Minahasa, Sulawesi Utara. Desa ini terbentuk sebagai hasil pemekaran dari Desa Tompaso Dua pada Tanggal 5 maret 2012 Diresmikan oleh Bupati Stevanus V. Runtu, yang memiliki sejarah panjang sebagai pusat pemukiman dan pertanian tradisional di wilayah tersebut. Sebelumnya masih jaga 5 desa tompaso 2 Dan pejabat hukum tua waktu itu Bpk. Jerry Pola' !!} 
                    </div>
                    
                    {{-- Pengecekan if menggunakan null coalescing (BARIS INI TELAH DIBERSIHKAN DARI KARAKTER TERSEMBUNYI) --}}
                    @if(($profil->tahun_berdiri ?? false))
                    <p class="mt-4 text-sm italic" style="color:#1a1919 !important;"> {{-- Teks tahun jadi putih --}}
                        Desa secara resmi berdiri pada tahun {{ $profil->tahun_berdiri }}.
                    </p>
                    @else
                    <p class="mt-4 text-sm italic" style="color:#1a1919 !important;">
                        Desa secara resmi berdiri pada tahun 2012.
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 5. PETA LOKASI & GEOGRAFIS (URUTAN KELIMA) --}}
    <section id="geografis" class="section">
        <div class="container">
            <h2 class="text-3xl font-extrabold mb-8 text-center" style="color:var(--color-primary);">Kondisi Geografis dan Peta Lokasi</h2>
            <div class="peta-geografis-grid">
                
                {{-- Detail Geografis (Kiri) --}}
                <div class="profile-card geografis-details">
                    <h3 class="font-bold text-xl mb-4" style="color:var(--color-text-dark);">Detail Wilayah</h3>
                    <table>
                        {{-- Luas dan Ketinggian --}}
                        <tr>
                            <td>Luas Total</td>
                            <td>: {{ number_format($profil->luas_wilayah ?? 0, 0, ',', '.') }} Ha</td>
                        </tr>
                        <tr>
                            <td>Ketinggian </td>
                            <td> : ± {{ $profil->ketinggian_mdpl ?? 0 }}Mdpl</td>
                        </tr>
                    
                        {{-- Batas Wilayah --}}
                        <tr>
                            <td colspan="2" class="pt-4 pb-2 font-extrabold">Batas Wilayah</td>
                        </tr>
                        <tr>
                            <td>Utara</td>
                            <td>{{ $profil->batas_wilayah_utara ?? '[Data Belum Diisi]' }}</td>
                        </tr>
                        <tr>
                            <td>Selatan</td>
                            <td>{{ $profil->batas_wilayah_selatan ?? '[Data Belum Diisi]' }}</td>
                        </tr>
                        <tr>
                            <td>Timur</td>
                            <td>{{ $profil->batas_wilayah_timur ?? '[Data Belum Diisi]' }}</td>
                        </tr>
                        <tr>
                            <td>Barat</td>
                            <td>{{ $profil->batas_wilayah_barat ?? '[Data Belum Diisi]' }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Peta Lokasi (Kanan) --}}
                <div class="profile-card">
                    <h3 class="font-bold text-xl mb-4" style="color:var(--color-text-dark);">Peta Lokasi Desa</h3>
                    <div style="height: 400px; background-color: #eee; border-radius: 8px;">
                        {{-- Placeholder Peta - Anda bisa menggantinya dengan iframe Google Maps --}}
                        <img src="peta.jpg" alt="Peta Lokasi Desa" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // FUNGSI JAVASCRIPT UNTUK HOVER EFFECT (TITLE/TOOLTIP)
    document.addEventListener('DOMContentLoaded', function() {
        const items = document.querySelectorAll('.perangkat-item');

        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const position = item.getAttribute('data-position');
            
            // Menggunakan title attribute bawaan browser untuk Tooltip
            item.setAttribute('title', `${name}\nJabatan: ${position}`);
        });
    });
</script>
@endpush