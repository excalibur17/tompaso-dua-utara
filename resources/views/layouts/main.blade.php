<!doctype html>
<html lang="id">
<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    
    {{-- TITLE: Diambil dari section 'title' di halaman anak --}}
    <title>@yield('title', 'Desa Tompaso Dua Utara')</title> 

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    {{-- Panggilan untuk Font Awesome (Wajib untuk ikon user/mata/kalender di berita) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    {{-- KONSOLIDASI PANGGILAN CSS & JS: Panggil SEMUA file yang dibutuhkan HANYA di satu tempat --}}
    @vite(['resources/css/style.css', 'resources/css/main.css', 'resources/js/script.js', 'resources/js/app.js']) 

</head>
{{-- PERUBAHAN KRITIS: Tambahkan @yield('bodyClass') di tag <body> --}}
<body class="@yield('bodyClass')">
    
    {{-- ********** HEADER BLOCK ********** --}}
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand">
                <img src="{{ asset('logo-minahasa.png') }}" alt="Logo Desa" class="logo">
                <div class="brand-text">
                    <div class="village-name">Desa Tompaso Dua Utara</div>
                    <div class="village-sub">Kecamatan Tompaso Barat • Kabupaten Minahasa</div>
                </div>
            </div>

            <nav class="nav" id="main-nav">
                <button class="nav-toggle" id="navToggle" aria-label="menu">☰</button>
                <ul class="nav-list">
                    
                    {{-- PERBAIKAN KRITIS: MENGGUNAKAN route() UNTUK SEMUA LINK --}}
                    <li><a href="{{ url('/') }}">Beranda</a></li> 
                    
                    <li><a href="{{ route('desa.profile') }}">Profil Desa</a></li>
                    <li><a href="{{ route('desa.population') }}">Data Penduduk</a></li>
                    <li><a href="{{ route('desa.apb') }}">APB Desa</a></li>
                    <li><a href="{{ route('desa.potensi') }}">Potensi</a></li>
                    <li><a href="{{ route('desa.news.index') }}">Berita</a></li>
                    
                    {{-- Link Admin (Hanya muncul jika sudah login sebagai admin) --}}
                    @auth
                        @if (Auth::user()->isAdmin())
                            <li><a href="{{ url('/admin') }}">Dashboard Admin</a></li>
                        @endif
                    @endauth
                    
                    {{-- PERUBAHAN DISINI: Ganti 'Kontak' menjadi 'Login' untuk Dashboard Admin --}}
                    {{-- Asumsi menggunakan route 'login' Laravel default --}}
                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li> 
                    @endguest
                    {{-- Catatan: Link 'Kontak' di footer tetap ada dan dapat diakses melalui footer --}}

                </ul>
            </nav>
        </div>
    </header>
    {{-- ********************************** --}}

    <main>
        {{-- PLACEHOLDER: Konten unik akan dimasukkan di sini --}}
        @yield('content')
    </main>

    {{-- ********** FOOTER BLOCK ********** --}}
    <footer id="kontak" class="site-footer">
        <div class="container footer-grid">

            <div class="footer-column">
                <div class="footer-brand">
                    <img src="{{ asset('logo-minahasa.png') }}" alt="Logo Kab. Minahasa" class="footer-logo">
                    <div class="footer-address">
                        <h3>Pemerintah Desa Tompaso Dua Utara</h3>
                        <p>Jl. Desa Tompaso Dua Utara — Kecamatan Tompaso Barat, Kabupaten Minahasa. Provinsi Sulawesi Utara.</p>
                    </div>
                </div>
            </div>

            <div class="footer-column">
                <h4>Hubungi Kami</h4>
                <p>
                    <strong>Telepon:</strong> 082194118118(Visi Erungan)<br>
                    <strong>Email:</strong> DesaTompasoDuaUtara@gmail.com<br>
                    <strong>Ig:</strong> Desa Tompaso Dua Utara<br >
                    <a class="link" href="https://web.facebook.com/share/g/1BJ7G1wxBM/">Forum Jual Beli</a>
                </p>
            </div>
        </div>

        <div class="footer-bottom container">
            <small>© <span id="year"></span> Pemerintah Desa Tompaso Dua Utara </small>
        </div>
    </footer>
    {{-- ********************************** --}}

    {{-- Push scripts dari halaman anak dimuat di sini --}}
    @stack('scripts')

    <script>
        // Script untuk tahun otomatis di footer (opsional)
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>
</html>