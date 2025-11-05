@extends('layouts.main')

{{-- Menambahkan kelas 'is-solid-header' agar navbar tidak transparan --}}
@section('bodyClass', 'is-solid-header')

@section('title', $berita->judul)

@section('content')
    
    @push('styles')
    <style>
        /* Variabel Warna Kustom (dibersihkan dari karakter NBSP) */
        :root {
            --green-700: #2b7a4b;
            --green-500: #3da05d;
            --gold: #d3a31a;
            --muted: #6b6b6b;
            --accent-contrast: #ffffff;
            --bg: #f7f7f7;
            --card: #ffffff;
            --shadow: 0 4px 10px rgba(0,0,0,0.05);
            /* VARIABEL UNTUK CARD ARTIKEL */
            --card-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            --text-color: #333;
        }

        /* GAYA CARD UTAMA ARTIKEL (Card/Border) */
        .article-card {
            background-color: var(--card); /* Latar belakang putih */
            border-radius: 12px; /* Sudut melengkung */
            padding: 40px; /* Jarak di dalam card */
            box-shadow: var(--card-shadow); /* Efek bayangan */
            margin-top: 20px;
        }
        
        /* Tambahkan media query untuk padding yang lebih kecil di mobile */
        @media (max-width: 768px) {
            .article-card {
                padding: 20px;
                margin-top: 10px;
                border-radius: 8px;
            }
        }
        
        /* PERBAIKAN: Metadata Sederhana (Simple Metadata) */
        .simple-metadata {
            /* Menggunakan gaya yang ringkas seperti di referensi */
            font-size: 14px; 
            color: var(--muted);
            margin-bottom: 20px; 
            display: flex;
            align-items: center;
            gap: 15px; 
        }
        
        .simple-metadata i {
            color: var(--muted); 
            font-size: 14px;
            margin-right: 2px;
        }

        /* --- GAYA KONTEN ARTIKEL (UNTUK MERAPIKAN MARKDOWN) --- */
        .article-content {
            line-height: 1.7; 
            font-size: 1.05em;
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
        }

        .article-content h1, .article-content h2 {
            color: var(--green-700);
            margin-top: 40px; 
            margin-bottom: 15px;
            font-weight: 700;
            border-bottom: 2px solid #eee; 
            padding-bottom: 5px;
        }

        /* Gaya H3 Disederhanakan (Untuk sub-judul tanpa garis bawah) */
        .article-content h3 {
            color: #222; 
            font-size: 1.5em; 
            font-weight: 700;
            margin-top: 30px; 
            margin-bottom: 15px;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .article-content p {
            margin-bottom: 20px;
        }
        
        /* Merapikan Daftar (List Item) */
        .article-content ul, .article-content ol {
            margin: 10px 0 20px 0;
            padding-left: 25px;
            color: var(--text-color);
            line-height: 1.6;
        }

        .article-content ul li {
            margin-bottom: 5px;
        }
        
        /* Gaya Tombol Outline (Tidak dipakai, tapi dipertahankan) */
        .btn.outline {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            background: transparent;
            color: var(--green-700);
            border: 2px solid var(--green-700); 
            transition: all 0.3s ease;
        }
        .btn.outline:hover {
            background: var(--green-700); 
            color: var(--accent-contrast);
        }
        
        /* Gaya Tombol Solid (Dipakai untuk Kontras) */
        .btn.solid {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            background: var(--green-700); 
            color: var(--accent-contrast); 
            border: 2px solid var(--green-700);
            transition: all 0.3s ease;
        }
        .btn.solid:hover {
            background: var(--green-500); 
            border: 2px solid var(--green-500);
        }

        /* Gaya Khusus untuk Penulis di Akhir Konten */
        .article-content .author-footer {
            margin-top: 30px; /* Jarak dari paragraf terakhir */
            font-weight: 600;
            font-size: 1.05em;
            color: #222;
        }

        /* Hapus semua gaya sidebar karena sidebar telah dihapus */
    </style>
    @endpush

    <section class="section">
        {{-- Layout 1 kolom penuh (konten utama mengambil semua lebar) --}}
        <div class="container grid grid-cols-1">
            
            {{-- *** PEMBUNGKUS CARD ARTIKEL *** --}}
            <div class="main-content **article-card**">
                {{-- JUDUL ARTIKEL --}}
                <h1 class="text-4xl lg:text-5xl font-extrabold mb-4" style="color: var(--green-700); line-height: 1.2;">
                    {{ $berita->judul }}
                </h1> 
                
                {{-- METADATA ARTIKEL --}}
                <div class="simple-metadata">
                    <span><i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->translatedFormat('d F Y') }}</span>
                    <span class="ml-2"> | </span>
                    <span>Ditulis oleh: <strong>{{ $berita->penulis }}</strong></span>
                    <span class="ml-2"> | </span>
                    <span><i class="fas fa-eye"></i> Dilihat: {{ number_format($berita->dilihat_count) }} kali</span>
                </div>

                @if($berita->gambar_utama)
                {{-- GAMBAR UTAMA ARTIKEL --}}
                {{-- Menghapus shadow-2xl di figure karena sudah ada shadow di article-card --}}
                <figure class="mb-12 rounded-xl overflow-hidden bg-gray-100"> 
                    <img src="{{ asset('storage/' . $berita->gambar_utama) }}" 
                            alt="{{ $berita->judul }}" 
                            class="w-full object-cover max-h-[500px] h-full" 
                            style="height: auto; max-height: 500px;">
                </figure>
                @endif

                {{-- ISI KONTEN ARTIKEL --}}
                <div class="prose max-w-none text-gray-800 article-content">
                    {!! $berita->konten !!} 

                    {{-- MENAMBAHKAN PENULIS DI AKHIR KONTEN --}}
                    <p class="author-footer">Penulis: <strong>{{ $berita->penulis }}</strong></p>
                </div>

                {{-- Tombol Sosial Share --}}
                <div class="mt-8 pt-4">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Bagikan:</p>
                    <a href="#" class="inline-block mr-3 text-blue-600"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="inline-block mr-3 text-blue-400"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="inline-block mr-3 text-green-600"><i class="fab fa-whatsapp fa-lg"></i></a>
                    <a href="#" class="inline-block mr-3 text-blue-800"><i class="fab fa-linkedin-in fa-lg"></i></a>
                </div>

                {{-- TOMBOL KEMBALI (Menggunakan kelas 'solid' agar terlihat) --}}
                <div class="mt-16 pt-6 border-t border-gray-200">
                    <a href="{{ route('desa.news.index') }}" class="btn **solid**">
                        &larr; Kembali ke Daftar Berita
                    </a>
                </div>
            </div> {{-- Akhir main-content article-card --}}
            
        </div>
    </section>
@endsection