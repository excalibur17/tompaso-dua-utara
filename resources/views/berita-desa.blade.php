@extends('layouts.main')

{{-- Menambahkan class ke tag <body> untuk memastikan header solid --}}
@section('bodyClass', 'is-solid-header')

{{-- Mengisi section 'title' di layout main untuk judul halaman --}}
@section('title', 'Berita Desa Tompaso Dua Utara')

@section('content')

    {{-- 
        PERBAIKAN KRITIS: Menggunakan SATU section untuk Judul dan Konten Kartu.
        Hapus section 'light' terpisah agar padding tidak ganda.
        ID 'daftar-berita' digunakan sebagai penanda untuk styling judul.
    --}}
    <section id="daftar-berita" class="section">
        <div class="container">
            
            {{-- JUDUL DAN DESKRIPSI (Gaya rata kiri dikontrol oleh CSS) --}}
            {{-- Hapus kelas Tailwind 'text-center' dan 'mx-auto' --}}
            <h1 class="section-title">Berita Desa</h1> 
            <p class="muted" style="max-width: 900px;">
                Menyajikan informasi terbaru tentang peristiwa, berita terkini, dan kegiatan jurnalistik dari Desa Tompaso Dua Utara.
            </p>
            
            {{-- Grid Kartu Berita --}}
            {{-- Menggunakan class kustom 'grid cards-3' --}}
            <div class="grid cards-3">
                
                {{-- PERULANGAN DATA DINAMIS --}}
                @forelse ($berita as $item)
                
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
                                    <i class="fas fa-user-circle"></i>
                                    <span>{{ $item->penulis ?? 'Administrator' }}</span>
                                </span>
                                <span class="flex items-center">
                                    <i class="far fa-eye"></i>
                                    <span>Dilihat {{ number_format($item->dilihat_count ?? 0) }} kali</span>
                                </span>
                            </div>
                        </div>
                        
                        {{-- Tombol Tanggal (di posisi absolute kanan bawah) --}}
                        <div class="news-date-tag">
                            <p>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('d') }}</p>
                            <p>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('M') }}</p>
                            <p>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('Y') }}</p>
                        </div>
                    </a>
                </div>

                @empty
                    {{-- Pesan jika tidak ada data berita --}}
                    <div class="col-span-full text-center p-12 bg-gray-50 rounded-lg w-full">
                        <p class="text-xl font-semibold text-gray-700">Belum ada Berita yang dipublikasikan.</p>
                        <p class="text-sm text-gray-500 mt-2">Silakan tambahkan artikel baru melalui Dashboard Admin.</p>
                    </div>
                @endforelse
            </div>
            
            {{-- Paginasi --}}
            @if ($berita->hasPages())
            <div class="pagination-nav">
                {{-- Menggunakan vendor/pagination/custom-news --}}
                {{ $berita->links('vendor.pagination.custom-news') }} 
            </div>
            @endif

        </div>
    </section>

@endsection

@push('styles')
    {{-- Pastikan Anda memuat Font Awesome di Layouts/main.blade.php --}}
@endpush
