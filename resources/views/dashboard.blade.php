@extends('layouts.main')

{{-- Mengisi section 'title' di layout main --}}
@section('title', 'Desa Tompaso Dua Utara — Beranda')

@section('content')
    @php
        use Illuminate\Support\Str;
        
        // 1. Ambil Model Apbdes
        use App\Models\Apbdes;
        // ⚡️ TAMBAHAN: Ambil Model Berita
        use App\Models\Berita;

        // Data $penduduk dan $perangkatDataDashboard kini di-pass dari VillageController
        
        // 2. Ambil data APBDes terbaru berdasarkan tahun anggaran tertinggi
        $latestApbdes = Apbdes::latest('tahun_anggaran')->first();

        // ⚡️ TAMBAHAN: Ambil 3 Berita Terbaru
        $latestNews = Berita::latest('tanggal_publikasi')->limit(3)->get();

        // 3. Ekstrak data yang diperlukan (dengan fallback ke nilai 0 atau placeholder)
        $apbdes_tahun = $latestApbdes->tahun_anggaran ?? 'N/A';
        $apbdes_pendapatan = $latestApbdes->total_pendapatan ?? 0;
        $apbdes_belanja = $latestApbdes->total_belanja ?? 0;
        
        // Perhitungan Surplus/Defisit untuk info tambahan
        $apbdes_surplus_defisit = $apbdes_pendapatan - $apbdes_belanja;

        $apbdes_pendapatan_formatted = number_format($apbdes_pendapatan, 0, ',', '.');
        $apbdes_belanja_formatted = number_format($apbdes_belanja, 0, ',', '.');
        $apbdes_surplus_defisit_formatted = number_format($apbdes_surplus_defisit, 0, ',', '.');
        
        // ⚡️ Definisikan warna hijau yang kuat (asumsi warna primer navbar)
        $navbar_green = '#2E8B57'; // Warna hijau tua yang umum dipakai

        // ⚡️ DATA POTENSI UTAMA (Diambil elemen pertama saja)
        $potensiUtama = [
            'title' => 'Potensi Desa Tompaso Dua Utara', 
            'subtitle' => 'Desa Tompaso Dua Utara memiliki sejumlah potensi desa yang luar biasa di sektor agrikultur, ekowisata, dan UMKM lokal.', 
            'image' => 'pemandangan.png'
        ];
    @endphp

    <section id="home" class="hero">
        <div class="slider-container">
            <div class="slide" style="background-image: url('pemandangan.png');" role="img" aria-label="Pemandangan"></div>
            <div class="slide" style="background-image: url('milord.png');" role="img" aria-label="Patung Kuda Desa"></div>
            <div class="slide" style="background-image: url('SHS.png');" role="img" aria-label="Acara Desa"></div>
            <div class="slide" style="background-image: url('kemajemukan.png');" role="img" aria-label="Acara Desa"></div>
        </div>
        </div>
        <div class="hero-overlay"></div>
        <button class="slide-btn prev" aria-label="Slide Sebelumnya">❮</button>
        <button class="slide-btn next" aria-label="Slide Selanjutnya">❯</button>
        <div class="container hero-content">
            <h1>Selamat Bakudapa <br> Website Resmi Desa Tompaso Dua Utara</h1>
            <p class="subtitle">Sumber Informasi Tentang Pemerintahan Desa Tompaso Dua Utara<br>
                Desa Pancasila Dengan Keberagaman Agama, Suku Dan Bahasa.<br>
                Potensi Kemajemukan Desa Ini Sebagai Implementasi Dalam Merajut Harmoni</p>
        </div>
    </section>

    <section id="profil" class="section light">
        <div class="container two-col">
            <div>
                <h2>Jelajahi Desa</h2>
                <p>
                    Melalui website ini, Anda dapat menjelajahi segala
                    hal yang terkait dengan Desa, menjadikannya 
                    "pusat informasi yang transparan". 
                    Telusuri detail aspek pemerintahan, data demografi penduduk,
                    profil lengkap potensi Desa, serta berbagai liputan dan berita 
                    penting tentang Desa.
                </p>
            </div>
            <div class="card card-spotlight">
                <img src="pemandangan.png" alt="Pemandangan desa" />
            </div>
        </div>
    </section>

    {{-- START: SECTION SAMBUTAN (BACKGROUND HIJAU & PERBAIKAN FONT COLOR) --}}
    <section id="sambutan" class="section" style="background-color: {{ $navbar_green }}; color: white;"> 
        <div class="container two-col align-center">
            
            <div class="sambutan-photo">
                {{-- Asumsi foto Hukum Tua ada di kades.jpg jika tidak ada data profil --}}
                <img src="{{ asset('HUKUMTUA.png') }}" alt="Foto Hukum Tua" class="circular-photo">
            </div>

            <div class="sambutan-text">
                {{-- Judul dan Nama diubah ke Putih --}}
                <h2 class="red-title" style="color: white;">Sambutan Hukum Tua Tompaso Dua Utara</h2>
                <h3 class="name" style="color: white;">JERRY POLA</h3>
                {{-- ⚡️ PERBAIKAN: Ubah warna HUKUM TUA menjadi PUTIH dan ditebalkan --}}
                <p class="role" style="color: white; font-weight: bold;">HUKUM TUA</p> 
                
                <div class="quote-box">
                    {{-- Teks kutipan diubah ke Putih --}}
                    <p style="color: white;">
                        SELAMAT DATANG DI WEBSITE RESMI DESA TOMPASO DUA UTARA.
                        WEBSITE INI DI BUAT UNTUK MEMPERMUDAH SISTEM DAN TATAKELOLA 
                        KERJA PEMERINTAH DESA SERTA MEMPERMUDAH PENYAMPAIAN INFORMASI DI 
                        SETIAP AGENDA DAN KEGIATAN PEMERINTAH DESA KEPADA MASYARAKAT AGAR
                        TERBANGUN TRANSPARANSI INFORMASI BAIK ADMINISTRASI DAN PERENCANAAN 
                        PEMBANGUNAN.
                    </p>
                </div>
            </div>
        </div>
    </section>
    {{-- END: SECTION SAMBUTAN --}}

    {{-- START: SECTION PEMERINTAHAN (BACKGROUND PUTIH) --}}
    <section id="pemerintahan" class="section light">
        <div class="container">
            <h2>Struktur Pemerintahan</h2>
            <p class="muted">Pengurus desa dan struktur organisasi.</p>
            <div class="grid cards-4">
                {{-- ⚡️ PERUBAHAN UTAMA: Menggunakan data dinamis dari controller --}}
                @forelse ($perangkatDataDashboard as $person)
                    <article class="person">
                        @php
                            // Tentukan URL foto. Jika path adalah URL (misal placeholder), gunakan langsung. Jika bukan, gunakan asset('storage/' . path)
                            $photoUrl = Str::contains($person['photo_path'], ['http', '://']) 
                                                     ? $person['photo_path'] 
                                                     : asset('storage/' . $person['photo_path']);
                        @endphp
                        {{-- Jika foto_path kosong atau null, gunakan placeholder NK --}}
                        <img src="{{ $person['photo_path'] ? $photoUrl : 'https://placehold.co/420x420/90EE90/047857?text=NK' }}" 
                             alt="{{ $person['role'] }}">
                        <h3>{{ $person['name'] }}</h3>
                        <p class="role">{{ $person['role'] }}</p>
                    </article>
                @empty
                    <p class="col-span-4 text-center text-gray-500">Data perangkat desa belum tersedia.</p>
                @endforelse
            </div>
            
            <div class="more-link">
                <a href="{{ route('desa.profile') }}">Lihat struktur lebih lengkap →</a>
            </div>
        </div>
    </section>
    {{-- END: SECTION PEMERINTAHAN --}}

    {{-- START: SECTION ADMINISTRASI PENDUDUK (BACKGROUND HIJAU & PERBAIKAN FONT COLOR) --}}
    <section id="penduduk" class="section" style="background-color: {{ $navbar_green }}; color: white;">
        <style>
            /* CSS Khusus untuk Tampilan Statistik Gradasi (Dipertahankan) */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(1, 1fr);
                gap: 1.5rem;
                margin-top: 2rem;
            }
            @media (min-width: 640px) {
                .stats-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
            @media (min-width: 1024px) {
                .stats-grid {
                    grid-template-columns: repeat(4, 1fr);
                }
            }
            .stat-card {
                padding: 1.5rem;
                color: white;
                border-radius: 0.75rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 120px;
                transition: transform 0.3s ease;
            }
            .stat-card:hover {
                transform: translateY(-5px);
            }
            .stat-value {
                font-size: 2.5rem;
                font-weight: 800; /* Extra bold */
                line-height: 1;
            }
            .stat-label {
                font-size: 1rem;
                font-weight: 600; /* Semibold */
                margin-top: 0.5rem;
            }

            /* Warna Gradasi */
            .bg-gradient-populasi {
                background-image: linear-gradient(to right, #4CAF50, #8BC34A); /* Hijau */
            }
            .bg-gradient-laki {
                background-image: linear-gradient(to right, #FFC107, #FFEB3B); /* Kuning */
            }
            .bg-gradient-perempuan {
                background-image: linear-gradient(to right, #E91E63, #F06292); /* Pink */
            }
            .bg-gradient-kk {
                background-image: linear-gradient(to right, #03A9F4, #4FC3F7); /* Biru */
            }
            
            /* --- GAYA POTENSI SLIDER STATIS --- */
            .potensi-static {
                position: relative;
                overflow: hidden;
                width: 100%;
                height: 400px; /* Tinggi tampilan statis */
                border-radius: 0.75rem;
                background-size: cover;
                background-position: center;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
            }
            .potensi-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.65); /* Overlay gelap untuk kontras teks */
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 2rem;
            }
            .potensi-overlay h2 {
                color: white;
                font-size: 2.5rem;
                font-weight: 900;
                margin-bottom: 0.5rem;
                line-height: 1.2;
            }
            .potensi-overlay p {
                color: #e0e0e0;
                font-size: 1.125rem;
                margin-bottom: 1.5rem;
                max-width: 600px;
            }
            .potensi-overlay .button {
                background-color: #fce301; /* Warna Kuning / Emas yang Kontras */
                color: #2E8B57; /* Hijau Tua */
                font-weight: bold;
                padding: 0.75rem 2rem;
                border-radius: 0.5rem;
                text-decoration: none;
                transition: background-color 0.3s;
                display: inline-block;
                border: none;
            }
            .potensi-overlay .button:hover {
                background-color: #ffc107;
            }
            /* Media Query untuk ukuran font pada mobile */
            @media (max-width: 640px) {
                .potensi-overlay h2 {
                    font-size: 1.75rem;
                }
                .potensi-overlay p {
                    font-size: 0.9rem;
                }
            }

            /* --- GAYA NEWS CARD (DITAMBAHKAN UNTUK SECTION BERITA) --- */
            .news-card {
                background-color: white;
                border-radius: 0.75rem;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                position: relative;
                min-height: 400px; /* Tinggi minimum untuk konsistensi */
            }

            .news-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.15), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            }

            .news-card-image {
                width: 100%;
                height: 200px; /* Tinggi gambar yang konsisten */
                overflow: hidden;
            }

            .news-card-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .news-card-content {
                padding: 1.25rem;
                display: flex;
                flex-direction: column;
            }

            .news-card-title {
                font-size: 1.25rem;
                font-weight: 700;
                line-height: 1.3;
                margin-bottom: 0.5rem;
                color: var(--green-700);
            }

            .news-card-excerpt {
                font-size: 0.9rem;
                color: var(--muted);
                margin-bottom: 1rem;
                flex-grow: 1; /* Penting agar metadata selalu di bawah */
            }

            .news-card-meta {
                display: flex;
                gap: 1rem;
                font-size: 0.8rem;
                color: var(--muted);
                padding-top: 1rem;
                border-top: 1px solid #eee;
            }

            .news-card-meta i {
                margin-right: 0.25rem;
                font-size: 0.9rem;
            }
            /* Pastikan ikon Font Awesome dimuat jika belum (sebaiknya di layouts/main.blade.php) */
            @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
        </style>
        <div class="container">
            {{-- Warna heading diubah menjadi putih agar terlihat kontras dengan latar belakang hijau --}}
            <h2 class="text-3xl font-extrabold" style="color: white;">Administrasi Penduduk</h2>
            <p class="muted" style="color: rgba(255, 255, 255, 0.8);">Data dasar penduduk untuk keperluan publik.</p>

            <div class="stats-grid">
                {{-- 1. TOTAL PENDUDUK (Dynamic) --}}
                <div class="stat-card bg-gradient-populasi">
                    <div class="stat-value">{{ number_format($penduduk?->total_penduduk ?? 0, 0, ',', '.') }}</div>
                    <div class="stat-label">Penduduk</div>
                </div>
                
                {{-- 2. LAKI-LAKI (Dynamic) --}}
                <div class="stat-card bg-gradient-laki">
                    <div class="stat-value">{{ number_format($penduduk?->pria ?? 0, 0, ',', '.') }}</div>
                    <div class="stat-label">Laki-laki</div>
                </div>
                
                {{-- 3. PEREMPUAN (Dynamic) --}}
                <div class="stat-card bg-gradient-perempuan">
                    <div class="stat-value">{{ number_format($penduduk?->wanita ?? 0, 0, ',', '.') }}</div>
                    <div class="stat-label">Perempuan</div>
                </div>
                
                {{-- 4. KEPALA KELUARGA (Dynamic) --}}
                <div class="stat-card bg-gradient-kk">
                    <div class="stat-value">{{ number_format($penduduk?->kepala_keluarga ?? 0, 0, ',', '.') }}</div>
                    <div class="stat-label">Kepala Keluarga</div>
                </div>
            </div>
            
            <div class="more-link mt-8">
                {{-- Warna tautan diubah agar terlihat kontras dengan latar belakang hijau --}}
                <a href="{{ route('desa.population') }}" style="color: yellow;">Lihat data lebih lengkap →</a>
            </div>
        </div>
    </section>
    {{-- END: SECTION ADMINISTRASI PENDUDUK --}}

    <section id="apb" class="section">
        <div class="container two-col apb-flex-container"> {{-- Tambahkan kelas apb-flex-container --}}
            <div>
                {{-- ⚡️ PERBAIKAN: Menggunakan data dinamis --}}
                <h2 class="text-3xl font-extrabold" style="color:var(--color-primary);">
                    APB Desa {{ $apbdes_tahun }} (ringkasan)
                </h2>
                <p class="muted max-w-sm mb-6" style="color: var(--color-text-muted);">
                    Akses cepat dan transparan terhadap ringkasan APB Desa.
                </p>

                <div class="apb-cards-grid">
                    {{-- Card Pendapatan --}}
                    <a href="{{ route('desa.apb') }}" class="apb-card-item bg-gradient-to-br from-green-400 to-green-600 hover:from-green-500 hover:to-green-700">
                        <div class="apb-card-icon">
                            <i class="fas fa-arrow-alt-circle-down"></i> {{-- Ikon pendapatan --}}
                        </div>
                        <div class="apb-card-content">
                            <div class="apb-card-title">Pendapatan Desa</div>
                            <div class="apb-card-value">Rp{{ $apbdes_pendapatan_formatted }}</div>
                        </div>
                    </a>

                    {{-- Card Belanja --}}
                    <a href="{{ route('desa.apb') }}" class="apb-card-item bg-gradient-to-br from-red-400 to-red-600 hover:from-red-500 hover:to-red-700">
                        <div class="apb-card-icon">
                            <i class="fas fa-arrow-alt-circle-up"></i> {{-- Ikon belanja --}}
                        </div>
                        <div class="apb-card-content">
                            <div class="apb-card-title">Belanja Desa</div>
                            <div class="apb-card-value">Rp{{ $apbdes_belanja_formatted }}</div>
                        </div>
                    </a>

                    {{-- Card Surplus/Defisit (opsional, bisa ditambahkan) --}}
                    <a href="{{ route('desa.apb') }}" class="apb-card-item {{ $apbdes_surplus_defisit >= 0 ? 'bg-gradient-to-br from-blue-400 to-blue-600 hover:from-blue-500 hover:to-blue-700' : 'bg-gradient-to-br from-purple-400 to-purple-600 hover:from-purple-500 hover:to-purple-700' }}">
                        <div class="apb-card-icon">
                            <i class="fas fa-balance-scale"></i> {{-- Ikon keseimbangan --}}
                        </div>
                        <div class="apb-card-content">
                            <div class="apb-card-title">{{ $apbdes_surplus_defisit >= 0 ? 'Surplus Anggaran' : 'Defisit Anggaran' }}</div>
                            <div class="apb-card-value">Rp{{ $apbdes_surplus_defisit_formatted }}</div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="illustration apb-illustration"> {{-- Tambahkan kelas apb-illustration --}}
                <img src="https://images.unsplash.com/photo-1542744173-05336fcc7ad4?q=80&w=900&auto=format&fit=crop&ixlib=rb-4.0.3&s=ee88fb0d26a1b1f8f7b5f3b0112fcbcd" alt="Ilustrasi APB">
            </div>
        </div>
        
        <style>
            /* CSS yang Dipertahankan dari APB */
            .apb-flex-container {
                display: flex;
                flex-direction: column; 
                gap: 2rem; 
                align-items: flex-start; 
            }
            @media (min-width: 1024px) { 
                .apb-flex-container {
                    flex-direction: row; 
                    justify-content: space-between;
                    align-items: center; 
                }
            }
            .apb-flex-container > div:first-child {
                flex: 1; 
            }
            .apb-illustration {
                flex-shrink: 0; 
                width: 100%; 
                max-width: 400px; 
                height: auto;
                order: -1; 
                margin: 0 auto; 
            }
            .apb-illustration img {
                width: 100%;
                max-height: 300px; 
                object-fit: contain; 
                border-radius: 0.5rem; 
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            @media (min-width: 1024px) { 
                .apb-illustration {
                    order: 1; 
                    width: 50%; 
                }
            }
            .apb-cards-grid {
                display: grid;
                gap: 1rem; 
                grid-template-columns: repeat(1, 1fr); 
            }
            @media (min-width: 768px) { 
                .apb-cards-grid {
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
                    gap: 1.25rem; 
                }
            }
            .apb-card-item {
                display: flex;
                align-items: center;
                gap: 0.75rem; 
                padding: 1rem 1.25rem; 
                border-radius: 0.75rem; 
                color: white;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); 
                transition: all 0.3s ease-in-out;
                text-decoration: none; 
            }
            .apb-card-item:hover {
                transform: translateY(-5px) scale(1.02);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.1); 
            }
            .apb-card-icon {
                font-size: 2rem; 
                flex-shrink: 0; 
                opacity: 0.8;
            }
            .apb-card-content {
                flex-grow: 1; 
                min-width: 0; 
            }
            .apb-card-title {
                font-size: 0.875rem; 
                font-weight: 500; 
                margin-bottom: 0.125rem; 
                opacity: 0.9;
                white-space: nowrap; 
                overflow: hidden; 
                text-overflow: ellipsis; 
            }
            .apb-card-value {
                font-size: 1.5rem; 
                font-weight: 800; 
                line-height: 1.2;
                white-space: nowrap; 
                overflow: hidden; 
                text-overflow: ellipsis; 
            }
            /* Gradient Colors (Tailwind-like) */
            .bg-gradient-to-br.from-green-400.to-green-600 {
                background-image: linear-gradient(to bottom right, #4CAF50, #2E8B57); 
            }
            .hover\:from-green-500.hover\:to-green-700:hover {
                background-image: linear-gradient(to bottom right, #388E3C, #1B5E20); 
            }
            .bg-gradient-to-br.from-red-400.to-red-600 {
                background-image: linear-gradient(to bottom right, #F44336, #D32F2F); 
            }
            .hover\:from-red-500.hover\:to-red-700:hover {
                background-image: linear-gradient(to bottom right, #D32F2F, #B71C1C); 
            }
            .bg-gradient-to-br.from-blue-400.to-blue-600 {
                background-image: linear-gradient(to bottom right, #2196F3, #1976D2); 
            }
            .hover\:from-blue-500.hover\:to-blue-700:hover {
                background-image: linear-gradient(to bottom right, #1976D2, #0D47A1); 
            }
            .bg-gradient-to-br.from-purple-400.to-purple-600 {
                background-image: linear-gradient(to bottom right, #9C27B0, #7B1FA2); 
            }
            .hover\:from-purple-500.hover\:to-purple-700:hover {
                background-image: linear-gradient(to bottom right, #7B1FA2, #4A148C); 
            }

            /* --- GAYA NEWS CARD (DITAMBAHKAN UNTUK SECTION BERITA) --- */
            .news-card {
                background-color: white;
                border-radius: 0.75rem;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                position: relative;
                min-height: 400px; /* Tinggi minimum untuk konsistensi */
            }

            .news-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.15), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            }

            .news-card-image {
                width: 100%;
                height: 200px; /* Tinggi gambar yang konsisten */
                overflow: hidden;
            }

            .news-card-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .news-card-content {
                padding: 1.25rem;
                display: flex;
                flex-direction: column;
            }

            .news-card-title {
                font-size: 1.25rem;
                font-weight: 700;
                line-height: 1.3;
                margin-bottom: 0.5rem;
                color: var(--green-700);
            }

            .news-card-excerpt {
                font-size: 0.9rem;
                color: var(--muted);
                margin-bottom: 1rem;
                flex-grow: 1; /* Penting agar metadata selalu di bawah */
            }

            .news-card-meta {
                display: flex;
                gap: 1rem;
                font-size: 0.8rem;
                color: var(--muted);
                padding-top: 1rem;
                border-top: 1px solid #eee;
            }

            .news-card-meta i {
                margin-right: 0.25rem;
                font-size: 0.9rem;
            }
            /* Pastikan ikon Font Awesome dimuat jika belum (sebaiknya di layouts/main.blade.php) */
            @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
        </style>
    </section>

    {{-- ⚡️ START: SECTION POTENSI DESA (VERSI STATIS DENGAN TOMBOL) --}}
    <section id="potensi" class="section light">
        <div class="container">
            {{-- Menggunakan div statis dengan background-image dan overlay --}}
            <div class="potensi-static" 
                 style="background-image: url('{{ $potensiUtama['image'] }}');">
                
                <div class="potensi-overlay">
                    <h2>{{ $potensiUtama['title'] }}</h2>
                    <p>{{ $potensiUtama['subtitle'] }}</p>
                    
                    <a href="{{ route('desa.potensi') }}" class="button primary">Lihat Selengkapnya →</a>
                </div>
            </div>
        </div>
    </section>
    {{-- ⚡️ END: SECTION POTENSI DESA --}}
    
    {{-- ⚡️ SECTION BERITA TERBARU --}}
    <section id="berita" class="section light">
        <div class="container">
            <h2 class="section-title text-3xl font-extrabold text-green-700 text-center">Berita Terbaru Desa</h2>
            <p class="muted text-center max-w-lg mx-auto mb-10">
                Kumpulan informasi terkini tentang kegiatan, pengumuman, dan acara penting di Desa.
            </p>

            <div class="grid cards-3">
                {{-- PERULANGAN 3 BERITA TERBARU --}}
                @forelse ($latestNews as $item)
                
                <div class="news-card">
                    <a href="{{ route('desa.news.show', ['slug' => $item->slug]) }}" class="block">
                        <div class="news-card-image">
                            {{-- Memanggil Gambar dari storage Laravel --}}
                            <img src="{{ asset('storage/' . $item->gambar_utama) }}" 
                                alt="{{ $item->judul }}" 
                                class="w-full h-full object-cover"> 
                        </div>
                        
                        <div class="news-card-content">
                            <h3 class="news-card-title">
                                {{ $item->judul }}
                            </h3>
                            <p class="news-card-excerpt">
                                {{-- Mengambil 25 kata pertama --}}
                                {{ \Illuminate\Support\Str::words($item->ringkasan, 25, '...') }}
                            </p>
                            
                            {{-- Metadata --}}
                            <div class="news-card-meta">
                                <span class="flex items-center">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->translatedFormat('d F Y') }}</span>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                @empty
                    {{-- Pesan jika tidak ada data berita --}}
                    <div class="col-span-full text-center p-12 bg-gray-50 rounded-lg w-full">
                        <p class="text-xl font-semibold text-gray-700">Belum ada Berita yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="more-link text-center mt-10">
                <a href="{{ route('desa.news.index') }}" class="button primary">Lihat Semua Berita →</a>
            </div>
        </div>
    </section>

@endsection

{{-- MENGHAPUS @push('scripts') karena sudah tidak ada animasi slider --}}
