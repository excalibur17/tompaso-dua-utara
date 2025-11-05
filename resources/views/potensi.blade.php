@extends('layouts.main')

{{-- Menambahkan class ke tag <body> untuk memastikan header solid --}}
@section('bodyClass', 'is-solid-header')

{{-- Mengisi section 'title' di layout main untuk judul halaman --}}
@section('title', 'Potensi Unggulan Desa')

@section('content')

    {{-- INLINE CSS UNTUK MENGATASI GAMBAR TERPOTONG DAN LATAR BELAKANG --}}
    <style>
        /* Menargetkan card tempat gambar kuda Millord berada */
        #pertanian .card-spotlight {
            min-height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }
        
        /* Menargetkan gambar di dalam card */
        #pertanian .card-spotlight img {
            object-fit: contain !important;
            width: 100%;
            height: 100%;
            max-height: 400px;
        }

        /* --- PERBAIKAN LATAR BELAKANG PATUNG KUDA MILLORD --- */
        #pertanian {
            background-color: #2E8B57; /* Warna hijau tua */
            color: #ffffff;
        }
        #pertanian h2, #pertanian p {
            color: #ffffff;
        }
        #pertanian .card-spotlight {
            background-color: #ffffff;
            border-radius: 0.5rem;
        }
        
        /* --- PERBAIKAN MEMASTIKAN SUB-JUDUL HEADER BERWARNA HIJAU --- */
        .section.light h3 {
            color: #2E8B57 !important; /* Memaksa warna hijau tua yang konsisten */
        }
    </style>

    {{-- HEADER HALAMAN --}}
    <section class="section light">
        <div class="container">
            <h1 class="text-3xl font-bold mb-2 text-center">Potensi Unggulan Desa Tompaso Dua Utara</h1>
            <h3 class="text-xl text-center mb-4">Pengembangan Pariwisata, Sumber Daya Alam, dan SDM Berkelanjutan</h3>
        </div>
    </section>

    {{-- 1. POTENSI UTAMA: PARIWISATA & EKONOMI (PATUNG KUDA MILLORD) --}}
    <section id="pertanian" class="section">
        {{-- RESPONSIVE: Menggunakan grid 1 kolom di mobile, 2 kolom di medium ke atas --}}
        <div class="container grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="card card-spotlight">
                <img src="MILLORD.png" 
                     alt="Patung Kuda Millord" 
                     /> 
            </div>
            <div>
                <h2 class="text-3xl font-semibold">Patung Kuda Millord</h2> 
                <p>
                    Potensi patung kuda Milord adalah potensi ekonomi dan sosial melalui pengembangan pariwisata olahraga pacuan kuda di Minahasa. Patung ini menjadi ikon wisata baru di Tompaso dan simbol kebanggaan atas prestasi Milord, yang diharapkan dapat menjadi inspirasi bagi generasi penerus. Pemerintah Kabupaten Minahasa berencana menjadikannya pusat pengembangan pacuan kuda nasional dengan menjadikan Minahasa sebagai pusat kuda pacu di Indonesia. 
                    Potensi ekonomi dan pariwisata
                    Daya tarik wisata: Patung Milord menjadi ikon wisata olahraga baru yang strategis dan dapat menarik pengunjung, terutama penggemar pacuan kuda. 
                    Pengembangan wilayah: Lokasi patung di Tompaso diharapkan dapat meningkatkan status wilayah tersebut menjadi destinasi wisata tematik. 
                    Pengembangan ekonomi: Potensi pengembangan olahraga berkuda secara keseluruhan dapat membuka peluang ekonomi baru bagi masyarakat Minyahas. 
                </p>
            </div>
        </div>
    </section>

    {{-- 2. POTENSI UTAMA: EKOWISATA & ALAM (TAMAN SHS) --}}
    <section id="ekowisata" class="section light">
        <div class="container">
            
            {{-- BAGIAN 2.1: JUDUL, PARAGRAF SINGKAT, & GAMBAR (TATA LETAK DUA KOLOM) --}}
            {{-- RESPONSIVE: Menggunakan grid 1 kolom di mobile, 2 kolom di medium ke atas.
               md:order-1/md:order-2 digunakan untuk membalik urutan di desktop (teks kiri, gambar kanan) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                
                {{-- Konten Teks (Order 1 di mobile, Order 1 di desktop) --}}
                <div class="md:order-1">
                    <h2 class="text-3xl font-semibold text-green-700">Taman SHS</h2>
                    <h3 class="text-xl font-medium mb-4 text-gray-700">Taman Pustaka Dr. Sinyo Harry Sarundajang</h3>
                    <p class="mb-4">
                        Taman Pusaka SHS (Sinyo Harry Sarundajang) didirikan di Kawangkoan, Minahasa, sebagai wujud penghormatan abadi terhadap jasa mendiang Dr. Drs. Sinyo Harry Sarundajang. Beliau adalah mantan Gubernur Sulut dua periode dan Duta Besar RI. Taman ini utamanya berfungsi sebagai pusat literasi dan pustaka.
                    </p>
                </div>
                
                {{-- Konten Gambar (Order 2 di mobile, Order 2 di desktop) --}}
                <div class="card card-spotlight md:order-2">
                    <img src="SHS.jpg" alt="Gambar Taman Pustaka SHS" />
                </div>
            </div>
            
            {{-- BAGIAN 2.2: DESKRIPSI PANJANG (MEMANJANG DI BAWAH) --}}
            <div class="mt-8 border-t border-gray-200 pt-6">
                 <h4 class="text-xl font-semibold text-gray-700 mb-4">Latar Belakang dan Fungsi Taman Pusaka SHS</h4>
                <p>
                    Taman Pusaka SHS (Sinyo Harry Sarundajang) yang berlokasi di Kawangkoan, Kabupaten Minahasa, didirikan sebagai wujud penghormatan abadi terhadap jasa dan warisan mendiang Dr. Drs. Sinyo Harry Sarundajang. Beliau adalah tokoh negarawan yang sangat berpengaruh, dikenal sebagai mantan Gubernur Sulawesi Utara selama dua periode (2005-2015) dan pernah pula menjabat sebagai Duta Besar Republik Indonesia untuk Filipina. Taman ini utamanya berfungsi sebagai pusat literasi dan pustaka, yang menyimpan berbagai koleksi dan memorabilia penting, mulai dari buku, dokumen, hingga foto-foto yang menggambarkan perjalanan hidup, karir politik, dan pemikiran almarhum. Dengan demikian, Taman Pusaka SHS tidak hanya menjadi monumen fisik, tetapi juga monumen intelektual yang bertujuan menginspirasi generasi muda, khususnya dari tanah kelahirannya, dengan nilai-nilai kepemimpinan, pendidikan, dan pengabdian yang dicontohkan oleh SHS. Keberadaannya kini menjadi salah satu destinasi wisata tematik yang menonjolkan kekayaan sejarah lokal di wilayah Minahasa.
                </p>
            </div>

        </div>
    </section>

@endsection