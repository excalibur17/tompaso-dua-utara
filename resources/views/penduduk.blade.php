@extends('layouts.main')

{{-- Menambahkan class ke tag <body> untuk memastikan header solid --}}
@section('bodyClass', 'is-solid-header')

{{-- Mengisi section 'title' di layout main untuk judul halaman --}}
@section('title', 'Data Statistik Penduduk')

{{-- ⚡️ CSS EMBEDDED UNTUK TAMPILAN YANG KONSISTEN & TIPOGRAFI BARU --}}
<style>
    /* Mengimpor font Inter dari Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap');
    
    body {
        font-family: 'Inter', sans-serif;
    }
    
    /* ⚡️ PERBAIKAN TIPOGRAFI JUDUL UTAMA (Lebih bold) */
    .container h1 {
        font-weight: 900; /* Extra Black */
    }
    .container h2 {
        font-weight: 800; /* Extra Bold */
    }

    /* Styling Kartu Ringkasan */
    .summary-card {
        padding: 1.5rem;
        background-color: white;
        border-radius: 0.75rem; /* rounded-xl */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        min-height: 120px; 
    }
    .summary-card:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    .summary-icon-container {
        width: 80px;
        height: 80px;
        flex-shrink: 0;
        margin-right: 1.5rem;
        border-radius: 9999px; 
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 3rem; 
    }
    .summary-title {
        font-size: 1.125rem; /* text-lg */
        font-weight: 800; /* ⚡️ Lebih tebal dari sebelumnya (Semibold ke Extrabold) */
        color: #1f2937; /* Diperkuat */
        margin-bottom: 0.1rem;
    }
    .summary-value {
        font-size: 2.25rem; /* text-4xl */
        font-weight: 900; /* ⚡️ Paling tebal */
        margin-top: 0;
        color: #ef4444; /* text-red-600 */
        line-height: 1;
    }

    /* Layout responsive 2x2 */
    .summary-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 768px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* ⚡️ PENAMBAHAN: Layout Two-Col untuk Chart dan Keterangan */
    .two-col { 
        display: flex;
        flex-direction: column; /* Default: Kolom untuk Mobile */
        gap: 1.5rem;
    }
    @media (min-width: 900px) {
        .two-col {
            flex-direction: row; /* Desktop/Tablet Besar: Baris */
        }
        .two-col > div {
            flex: 1; /* Pastikan kedua kolom memiliki lebar yang sama */
        }
    }
    /* Pastikan Chart Container memiliki tinggi yang konsisten dan responsif */
    .chart-container-fixed {
        height: 400px;
        width: 100%;
        max-height: 80vh; /* Tambahan untuk menghindari ketinggian berlebihan di HP */
    }
    /* Pastikan Pie Chart tidak terlalu tinggi di desktop */
    #wilayah .card {
        height: 400px;
        max-height: 400px;
    }
</style>

@section('content')

@php
    // ⚡️ KOREKSI: Logika pembersihan data_rinci
    $dataRinciClean = $penduduk?->data_rinci ?? [];
    
    // Periksa dan bersihkan lapisan array ekstra (masalah umum dari data Repeater lama)
    if (is_array($dataRinciClean) && isset($dataRinciClean[0]) && is_array($dataRinciClean[0])) {
        $dataRinciClean = $dataRinciClean[0];
    }
    
    // Siapkan data untuk PHP dan JavaScript
    $usiaData = $dataRinciClean['komposisi_usia'] ?? [];
    $wilayahData = $dataRinciClean['wilayah'] ?? [];
    $totalPenduduk = $penduduk?->total_penduduk ?? 1;

    // Jika data usia/wilayah adalah object kosong, ubah menjadi array kosong
    if (is_object($usiaData)) { $usiaData = []; }
    if (is_object($wilayahData)) { $wilayahData = []; }
    
    $chartData = [
        'usia' => $usiaData,
        'wilayah' => $wilayahData,
        'total' => $totalPenduduk,
    ];
@endphp

    <section class="section light">
        <div class="container">
            {{-- H1 sekarang otomatis bold karena CSS body dan h1 --}}
            <h1 class="text-4xl font-extrabold mb-4 text-center text-red-600">DEMOGRAFI PENDUDUK</h1>
            <p class="muted text-center max-w-3xl mx-auto">
                Memberikan informasi lengkap mengenai karakteristik 
                demografi penduduk suatu wilayah. Mulai dari jumlah penduduk, usia, 
                jenis kelamin, tingkat pendidikan, pekerjaan, agama, dan aspek penting
                lainnya yang menggambarkan komposisi populasi secara rinci.
                (Data Tahun {{ $penduduk->tahun_data ?? 'N/A' }}).
            </p>
        </div>
    </section>

    <section id="ringkasan-populasi" class="section">
        <div class="container">
            <h2 class="text-3xl font-extrabold mb-8 text-red-600 text-left">Jumlah Penduduk dan Kepala Keluarga</h2>
            
            {{-- MENGGUNAKAN GRID CSS SEMATAN DENGAN IKON EMOJI --}}
            <div class="summary-grid">
                
                {{-- 1. TOTAL PENDUDUK --}}
                <div class="summary-card border-l-8 border-red-500/50">
                    <div class="summary-icon-container bg-red-50">
                        <span role="img" aria-label="family emoji">👪</span>
                    </div>
                    <div>
                        <p class="summary-title">TOTAL PENDUDUK</p>
                        <p class="summary-value">{{ number_format($penduduk?->total_penduduk ?? 0, 0, ',', '.') }} Jiwa</p>
                    </div>
                </div>
                
                {{-- 2. KEPALA KELUARGA --}}
                <div class="summary-card border-l-8 border-blue-500/50">
                    <div class="summary-icon-container bg-blue-50">
                        <span role="img" aria-label="house emoji">🏠</span>
                    </div>
                    <div>
                        <p class="summary-title">KEPALA KELUARGA</p>
                        <p class="summary-value">{{ number_format($penduduk?->kepala_keluarga ?? 0, 0, ',', '.') }} KK</p>
                    </div>
                </div>
                
                {{-- 3. PEREMPUAN --}}
                <div class="summary-card border-l-8 border-pink-500/50">
                    <div class="summary-icon-container bg-pink-50">
                        <span role="img" aria-label="woman emoji">👩</span>
                    </div>
                    <div>
                        <p class="summary-title">PEREMPUAN</p>
                        <p class="summary-value">{{ number_format($penduduk?->wanita ?? 0, 0, ',', '.') }} Jiwa</p>
                    </div>
                </div>
                
                {{-- 4. LAKI-LAKI --}}
                <div class="summary-card border-l-8 border-green-500/50">
                    <div class="summary-icon-container bg-green-50">
                        <span role="img" aria-label="man emoji">👨</span>
                    </div>
                    <div>
                        <p class="summary-title">LAKI-LAKI</p>
                        <p class="summary-value">{{ number_format($penduduk?->pria ?? 0, 0, ',', '.') }} Jiwa</p>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    {{-- 🌟 SECTION 1: KOMPOSISI USIA (PIRAMIDA) --}}
    <section id="usia" class="section light">
        <div class="container">
            <h2 class="text-2xl font-bold mb-6 text-red-600">Berdasarkan Kelompok Umur (Piramida Penduduk)</h2>
            <div class="card p-6 bg-white shadow-lg">
                {{-- ⚡️ DIUBAH: Menggunakan class CSS untuk mengatur tinggi chart --}}
                <div class="chart-container chart-container-fixed">
                    @if (!empty($usiaData))
                        <canvas id="usiaPyramidChart"></canvas>
                    @else
                        <p class="text-center text-gray-500 py-10">Data komposisi usia tidak tersedia.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
    
    {{-- 🌟 SECTION 2: WILAYAH/JAGA (PIE CHART) --}}
    <section id="wilayah" class="section">
        <div class="container">
            <h2 class="text-2xl font-bold mb-6 text-red-600">Berdasarkan Wilayah/Jaga</h2>
            <div class="two-col items-center">
                {{-- Placeholder untuk Pie Chart --}}
                <div class="card bg-white shadow-lg p-6 flex justify-center">
                    @if (!empty($wilayahData))
                        <canvas id="wilayahPieChart"></canvas>
                    @else
                        <p class="text-center text-gray-500 py-10">Data wilayah tidak tersedia.</p>
                    @endif
                </div>

                {{-- Keterangan Wilayah --}}
                <div class="card bg-white shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-3 text-red-600">Keterangan:</h3>
                    <ul class="space-y-2 text-gray-700">
                        @forelse ($wilayahData as $data)
                            <li>
                                <span class="font-bold">{{ $data['jaga'] ?? 'N/A' }}:</span> 
                                {{ number_format($data['jumlah'] ?? 0, 0, ',', '.') }} Jiwa
                                ({{ number_format((($data['jumlah'] ?? 0) / ($totalPenduduk)) * 100, 2, ',', '.') }}%)
                            </li>
                        @empty
                            <li>Data wilayah tidak tersedia.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTIONS LAMA (PEKERJAAN, PENDIDIKAN, AGAMA) TELAH DIHAPUS --}}

    {{-- ⚡️ Container Aman untuk Data JavaScript --}}
    <script id="chart-data" type="application/json">
        {!! json_encode($chartData) !!}
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // --- HELPER FUNCTION UNTUK MENINGKATKAN RESOLUSI CANVAS ---
        function setCanvasResolution(canvas) {
            const container = canvas.parentElement;
            if (!container) return 1; 

            const width = container.clientWidth;
            const height = container.clientHeight;
            
            canvas.width = width * 2;
            canvas.height = height * 2;
            
            canvas.style.width = width + 'px';
            canvas.style.height = height + 'px';

            return 2; // Return DPI scale factor
        }

        // --- WRAPPER UNTUK MENJAMIN DOM SUDAH TERSEDIA ---
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- MEMBACA DATA DARI CONTAINER AMAN ---
            const dataContainer = document.getElementById('chart-data');
            let data = {};
            try {
                data = JSON.parse(dataContainer.textContent);
            } catch (e) {
                console.error("Error parsing chart data from hidden script tag:", e);
                data = { usia: [], wilayah: [], total: 1 };
            }
            
            const usiaRaw = data.usia;
            const wilayahRaw = data.wilayah;
            const totalPenduduk = data.total;

            // --- 1. GRAFIK PIRAMIDA PENDUDUK (USIA) ---
            if (usiaRaw && usiaRaw.length > 0) {
                const usiaCanvas = document.getElementById('usiaPyramidChart');
                
                if (!usiaCanvas) return; 

                const devicePixelRatio = setCanvasResolution(usiaCanvas); // ⚡️ Panggil helper resolusi

                const labels = usiaRaw.map(item => item.rentang_usia);
                
                const lakiLakiData = usiaRaw.map(item => -(parseInt(item.laki_laki || 0) || 0)); 
                const perempuanData = usiaRaw.map(item => parseInt(item.perempuan || 0) || 0);

                const maxVal = Math.max(
                    ...usiaRaw.map(item => Math.abs(parseInt(item.laki_laki || 0) || 0)),
                    ...usiaRaw.map(item => parseInt(item.perempuan || 0) || 0)
                );
                const maxAxis = Math.ceil(maxVal / 10) * 10;

                const usiaData = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Laki-laki',
                            data: lakiLakiData,
                            backgroundColor: 'rgba(52, 211, 153, 0.8)',
                            borderColor: 'rgba(52, 211, 153, 1)',
                            borderWidth: 1,
                            barPercentage: 0.9,
                            categoryPercentage: 0.9,
                        },
                        {
                            label: 'Perempuan',
                            data: perempuanData,
                            backgroundColor: 'rgba(251, 113, 133, 0.8)',
                            borderColor: 'rgba(251, 113, 133, 1)',
                            borderWidth: 1,
                            barPercentage: 0.9,
                            categoryPercentage: 0.9,
                        }
                    ]
                };

                const usiaConfig = {
                    type: 'bar',
                    data: usiaData,
                    options: {
                        devicePixelRatio: devicePixelRatio,
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        label += Math.abs(context.parsed.x).toLocaleString() + ' Jiwa';
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                min: -maxAxis,
                                max: maxAxis,
                                ticks: {
                                    callback: function(value) {
                                        return Math.abs(value);
                                    }
                                }
                            },
                            y: {
                                stacked: true,
                                reverse: true 
                            }
                        }
                    }
                };

                new Chart(usiaCanvas, usiaConfig);
            }


            // --- 2. GRAFIK PIE CHART WILAYAH (JAGA) ---
            if (wilayahRaw && wilayahRaw.length > 0) {
                const wilayahCanvas = document.getElementById('wilayahPieChart');
                
                if (!wilayahCanvas) return; 

                const devicePixelRatio = setCanvasResolution(wilayahCanvas); // ⚡️ Panggil helper resolusi

                const labelsW = wilayahRaw.map(item => item.jaga);
                const valuesW = wilayahRaw.map(item => parseInt(item.jumlah || 0) || 0);

                const totalW = valuesW.reduce((sum, val) => sum + val, 0);
                const tooltipsW = wilayahRaw.map(item => 
                    `${item.jaga}: ${parseInt(item.jumlah || 0).toLocaleString()} Jiwa`
                );

                const pieData = {
                    labels: labelsW.map((label, index) => {
                        const percentage = totalPenduduk > 0 ? ((valuesW[index] / totalPenduduk) * 100).toFixed(2) : 0;
                        return `${label}: ${percentage}%`;
                    }),
                    datasets: [{
                        data: valuesW,
                        backgroundColor: ['#1e3a8a', '#34d399', '#facc15', '#ef4444', '#f97316', '#a855f7'],
                        hoverOffset: 4
                    }]
                };

                const pieConfig = {
                    type: 'doughnut',
                    data: pieData,
                    options: {
                        devicePixelRatio: devicePixelRatio, // ⚡️ Tambahkan DPI scale factor
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return tooltipsW[context.dataIndex]; 
                                    }
                                }
                            }
                        }
                    }
                };

                new Chart(wilayahCanvas, pieConfig);
            }
        }); // END DOMContentLoaded
    </script>
@endsection