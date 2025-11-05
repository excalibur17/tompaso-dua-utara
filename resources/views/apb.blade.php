@extends('layouts.main')

{{-- Menambahkan class ke tag

<body> --}}
    @section('bodyClass', 'is-solid-header')

    {{-- Judul halaman --}}
    @section('title', 'APBDes Tahun Anggaran ' . ($apbdes->tahun_anggaran ?? 'N/A'))

    {{-- START: Custom Styles untuk mempercantik tampilan --}}
    <style>
        :root {
            --color-primary: #2E8B57;
            /* Hijau Tua */
            --color-secondary: #f59e0b;
            /* Orange/Gold */
            --color-text-dark: #1f2937;
            --color-text-muted: #6b7280;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            /* Abu-abu muda */
        }

        /* ⚡️ PENAMBAHAN: Styling Scrollbar Webkit untuk Tabel Horizontal di Mobile */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        /* Styles untuk Header dan Section */
        .section {
            padding: 40px 0;
        }

        .section.light {
            background-color: #f9fafb;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Styles untuk Card (shadow dan border) */
        .card {
            border: 1px solid #e5e7eb;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        /* Styles untuk Ringkasan Stat */
        .stats-grid {
            display: grid;
            /* flexible columns with a sensible minimum so boxes can shrink */
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 1.5rem;
            /* Gap 6 */
            align-items: stretch;
        }

        .stat {
            color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            /* rounded-xl */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            /* shadow-xl */
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            /* Make stat content vertically centered and allow it to shrink when needed */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-width: 0; /* allow flex children to shrink inside grid */
        }

        .stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 20px -3px rgba(0, 0, 0, 0.2);
        }

        .stat-value {
            font-size: 1.625rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
            font-weight: 500;
        }

        /* Warna Stat Khusus */
        .stat.bg-green-500 {
            background: #dc2626;
        }

        /* Total Pendapatan (Merah) */
        .stat.bg-gold {
            background: #ca8a04;
        }

        /* Total Belanja */
        .stat.bg-blue-500 {
            background: #3b82f6;
        }

        /* Surplus/Defisit */
        .stat.bg-yellow-500 {
            background: #f59e0b;
        }

        /* Sisa Lebih Pembiayaan */

        /* Styles untuk Tabel */
        .rincian-table .bg-green-50 {
            background-color: #ecfdf5 !important;
        }

        .rincian-table .bg-red-50 {
            background-color: #fef2f2 !important;
        }

        .rincian-table .bg-blue-100 {
            background-color: #eff6ff !important;
        }

        .rincian-table .bg-yellow-50 {
            background-color: #fffdf5 !important;
        }

        .rincian-table .bg-yellow-100 {
            background-color: #fefce8 !important;
        }

        .rincian-table .bg-green-200 {
            background-color: #d1fae5 !important;
        }

        /* Tambahan untuk background hijau kuat di bagian bawah */
        .bg-green-700-custom {
            background-color: var(--color-primary);
        }

        /* FINAL FIX FOR H2 VISIBILITY */
        #ringkasan-anggaran .container h2 {
            color: white !important;
        }

        /* ⚡️ PERBAIKAN KRITIS UNTUK BACKGROUND DAN PADDING RINGKASAN */
        .ringkasan-wrapper {
            background-color: var(--color-primary);
            padding: 2rem 1rem;
            /* Padding internal untuk konten di dalam wrapper */
            margin: 0 auto;
            border-radius: 12px;
        }

        /* Media Queries untuk Responsif */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* On large screens make the second stat visually larger by increasing its column width
           but keep four columns so all four boxes remain in the same row */
        @media (min-width: 1024px) {
            .stats-grid {
                /* widen the second column while keeping 4 columns total */
                grid-template-columns: 1fr 1.6fr 1fr 1fr;
            }
        }

        @media (max-width: 640px) {

            /* KRITIS: Memaksa grid menjadi 1 kolom di mobile */
            .stats-grid {
                display: grid !important;
                grid-template-columns: 1fr !important;
                /* satu kolom */
                grid-auto-rows: auto;
                /* tiap card menyesuaikan tinggi kontennya */
                gap: 1rem !important;
                width: 100%;
                box-sizing: border-box;
            }

            .section {
                padding: 2rem 0;
            }

            .stat-value {
                font-size: 1.25rem;
            }

            /* OPTIMASI TABEL RESPONSIVE: Memastikan tabel bisa di-scroll horizontal */
            .rincian-table {
                min-width: 600px;
            }

            .rincian-table th:nth-child(2),
            .rincian-table td:nth-child(2) {
                width: 50%;
            }
        }
    </style>

    @section('content')
        @php
            // ⚡️ PERBAIKAN UTAMA: Menggunakan object standar kosong jika $apbdes null/undefined
            $apbdesObj = $apbdes ?? new \stdClass();

            // Data Default APBDes (Penting untuk menghindari Undefined Variable)
            $defaults = [
                'sumber_dana_desa' => 0,
                'sumber_add' => 0,
                'sumber_pad' => 0,
                'sumber_bantuan_lain' => 0,
                'total_pendapatan_transfer' => 0,
                'total_pendapatan' => 0,
                'belanja_pegawai' => 0,
                'belanja_barang_jasa' => 0,
                'belanja_modal' => 0,
                'belanja_tidak_terduga' => 0,
                'total_belanja' => 0,
                'silpa' => 0,
                'penyertaan_modal_desa' => 0,
                'surplus_defisit' => 0,
                'sisa_lebih_pembiayaan' => 0,
                'tahun_anggaran' => 'N/A'
            ];

            // Merge properties dari $apbdesObj dengan nilai default
            foreach ($defaults as $key => $default) {
                // Menggunakan nama variabel lokal yang sesuai dengan kode Anda
                if ($key === 'sumber_dana_desa') {
                    $dana_desa = $apbdesObj->$key ?? $default;
                } else if ($key === 'sumber_add') {
                    $add = $apbdesObj->$key ?? $default;
                } else if ($key === 'sumber_pad') {
                    $pad = $apbdesObj->$key ?? $default;
                } else if ($key === 'sumber_bantuan_lain') {
                    $bantuan_lain = $apbdesObj->$key ?? $default;
                } else if ($key === 'penyertaan_modal_desa') {
                    $penyertaan_modal = $apbdesObj->$key ?? $default;
                } else {
                    $$key = $apbdesObj->$key ?? $default;
                }
            }

            // 1. DATA PENDAPATAN (KODE 4) - Perhitungan total
            $total_pendapatan_val = $total_pendapatan > 0 ? $total_pendapatan : $total_pendapatan_transfer + $pad;
            $total = $total_pendapatan_val > 0 ? $total_pendapatan_val : 1;

            // 2. DATA BELANJA (KODE 5) - Perhitungan total
            $total_belanja_val = $total_belanja > 0 ? $total_belanja : $belanja_pegawai + $belanja_barang_jasa + $belanja_modal + $belanja_tidak_terduga;

            // Hitung ulang Surplus/Defisit
            $surplus_defisit_val = $total_pendapatan_val - $total_belanja_val;

            // Perhitungan Pembiayaan Netto
            $pembiayaan_netto = $silpa - $penyertaan_modal;

            // Hitung ulang Sisa Lebih Pembiayaan Anggaran
            $sisa_lebih_pembiayaan_val = $surplus_defisit_val + $pembiayaan_netto;

            $persen = function ($value) use ($total) {
                if ($total <= 1)
                    return 0;
                return round(($value / $total) * 100, 1);
            };

            $rincianBelanja = $rincianBelanja ?? [];
        @endphp

        {{-- HEADER --}}
        <section class="section light">
            <div class="container">
                <h1 class="text-3xl font-bold mb-4 text-center" style="color:var(--color-primary);">Anggaran Pendapatan dan
                    Belanja Desa (APBDes)</h1>
                <p class="muted text-center max-w-3xl mx-auto" style="color: var(--color-text-muted);">
                    Laporan realisasi dan perencanaan APBDes Desa Tompaso Dua Utara tahun anggaran
                    <strong id="tahun-anggaran">{{ $tahun_anggaran }}</strong>.
                </p>

                {{-- PILIHAN TAHUN --}}
                <div class="text-center mt-6">
                    <span class="text-sm font-semibold mr-2" style="color: var(--color-text-muted);">Pilih Tahun:</span>
                    <button
                        class="bg-blue- hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out"
                        style="background:var(--color-primary); border: none;">
                        {{ $tahun_anggaran }}
                    </button>
                </div>
            </div>
        </section>

        {{-- RINGKASAN --}}
        <section id="ringkasan-anggaran" class="section">
            <div class="container">
                {{-- ⚡️ PERBAIKAN: Konten Ringkasan dibungkus dalam div khusus untuk background hijau --}}
                <div class="ringkasan-wrapper">
                    <h2 class="text-2xl font-extrabold mb-8 text-center text-white bg-blue-500">
                        Ringkasan Keuangan Desa Tahun {{ $tahun_anggaran }}
                    </h2>
                    <div class="stats-grid">
                        {{-- Card Total Pendapatan (Merah) --}}
                        <div class="stat bg-green-500">
                            <div class="stat-value">
                                Rp {{ number_format($total_pendapatan_val, 0, ',', '.') }}
                            </div>
                            <div class="stat-label">Total Pendapatan</div>
                        </div>
                        <div class="stat bg-gold">
                            <div class="stat-value">
                                Rp {{ number_format($total_belanja_val, 0, ',', '.') }}
                            </div>
                            <div class="stat-label">Total Belanja</div>
                        </div>
                        <div class="stat bg-blue-500">
                            <div class="stat-value">
                                Rp {{ number_format($surplus_defisit_val, 0, ',', '.') }}
                            </div>
                            <div class="stat-label">Surplus / (Defisit)</div>
                        </div>
                        <div class="stat bg-yellow-500">
                            <div class="stat-value">
                                Rp {{ number_format($sisa_lebih_pembiayaan_val, 0, ',', '.') }}
                            </div>
                            <div class="stat-label">Sisa Lebih Pembiayaan</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- TABEL RINCIAN APBDES (Meniru Struktur Dokumen Resmi) --}}
        <section id="tabel-rincian" class="section">
            <div class="container">
                <h2 class="text-2xl font-extrabold mb-6 text-center" style="color:var(--color-primary);">
                    Tabel Rincian Anggaran
                </h2>
                <div class="overflow-x-auto card p-0 bg-white shadow-xl rounded-xl">
                    <table class="w-full text-left text-sm text-gray-700 rincian-table border-collapse">
                        <thead class="bg-gray-100 border-b-2 border-green-700 font-semibold text-gray-800 sticky top-0">
                            <tr>
                                <th class="py-3 px-4 w-1/12">KODE</th>
                                <th class="py-3 px-4 w-7/12">URAIAN</th>
                                <th class="py-3 px-4 text-right w-4/12">ANGGARAN (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- 4. PENDAPATAN --}}
                            <tr class="font-bold bg-green-50 border-t border-b">
                                <td class="py-3 px-4">4.</td>
                                <td class="py-3 px-4">PENDAPATAN</td>
                                <td class="py-3 px-4 text-right">Rp {{ number_format($total_pendapatan_val, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-500">4.2</td>
                                <td class="py-2 px-4 pl-8 font-medium">Pendapatan Transfer</td>
                                <td class="py-2 px-4 text-right font-medium">Rp
                                    {{ number_format($total_pendapatan_transfer, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-400"></td>
                                <td class="py-2 px-4 pl-12 text-gray-600">- Dana Desa (DD)</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($dana_desa, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-400"></td>
                                <td class="py-2 px-4 pl-12 text-gray-600">- Alokasi Dana Desa (ADD)</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp {{ number_format($add, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-400"></td>
                                <td class="py-2 px-4 pl-12 text-gray-600">- Bantuan Keuangan Lain</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($bantuan_lain, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-500">4.3</td>
                                <td class="py-2 px-4 pl-8 font-medium">Pendapatan Lain-lain</td>
                                <td class="py-2 px-4 text-right font-medium">Rp {{ number_format($pad, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="font-bold bg-green-50 border-b-2 border-green-200">
                                <td colspan="2" class="py-3 px-4 text-right text-green-700">JUMLAH PENDAPATAN</td>
                                <td class="py-3 px-4 text-right text-green-700">Rp
                                    {{ number_format($total_pendapatan_val, 0, ',', '.') }}</td>
                            </tr>

                            {{-- 5. BELANJA --}}
                            <tr class="font-bold bg-red-50 border-t-4 border-gray-200">
                                <td class="py-3 px-4">5.</td>
                                <td class="py-3 px-4">BELANJA</td>
                                <td class="py-3 px-4 text-right">Rp {{ number_format($total_belanja_val, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-500">5.1</td>
                                <td class="py-2 px-4 pl-8 text-gray-600">Belanja Pegawai</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($belanja_pegawai, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-500">5.2</td>
                                <td class="py-2 px-4 pl-8 text-gray-600">Belanja Barang dan Jasa</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($belanja_barang_jasa, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-500">5.3</td>
                                <td class="py-2 px-4 pl-8 text-gray-600">Belanja Modal</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($belanja_modal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-500">5.4</td>
                                <td class="py-2 px-4 pl-8 text-gray-600">Belanja Tidak Terduga</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($belanja_tidak_terduga, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="font-bold bg-red-50 border-b-2 border-red-200">
                                <td colspan="2" class="py-3 px-4 text-right text-red-700">JUMLAH BELANJA</td>
                                <td class="py-3 px-4 text-right text-red-700">Rp
                                    {{ number_format($total_belanja_val, 0, ',', '.') }}</td>
                            </tr>

                            {{-- SURPLUS / DEFISIT --}}
                            <tr class="font-extrabold bg-blue-100 border-b-2 border-blue-400">
                                <td colspan="2" class="py-3 px-4 text-right text-blue-700">SURPLUS / (DEFISIT)</td>
                                <td class="py-3 px-4 text-right text-blue-700">Rp
                                    {{ number_format($surplus_defisit_val, 0, ',', '.') }}</td>
                            </tr>

                            {{-- 6. PEMBIAYAAN --}}
                            <tr class="font-bold bg-yellow-50 border-t-4 border-gray-200">
                                <td class="py-3 px-4">6.</td>
                                <td class="py-3 px-4">PEMBIAYAAN</td>
                                <td class="py-3 px-4 text-right"></td>
                            </tr>
                            <tr class="font-semibold">
                                <td class="py-2 px-4 text-gray-500">6.1</td>
                                <td class="py-2 px-4 pl-8 text-gray-600">Penerimaan Pembiayaan</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp {{ number_format($silpa, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-600">6.1.1</td>
                                <td class="py-2 px-4 pl-12 text-gray-500">- SILPA Tahun Sebelumnya</td>
                                <td class="py-2 px-4 text-right text-gray-500">Rp {{ number_format($silpa, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="font-semibold">
                                <td class="py-2 px-4 text-gray-500">6.2</td>
                                <td class="py-2 px-4 pl-8 text-gray-600">Pengeluaran Pembiayaan</td>
                                <td class="py-2 px-4 text-right text-gray-600">Rp
                                    {{ number_format($penyertaan_modal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-4 text-gray-600">6.2.2</td>
                                <td class="py-2 px-4 pl-12 text-gray-500">- Penyertaan Modal Desa</td>
                                <td class="py-2 px-4 text-right text-gray-500">Rp
                                    {{ number_format($penyertaan_modal, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="font-bold bg-yellow-100 border-b-2 border-yellow-400">
                                <td colspan="2" class="py-3 px-4 text-right text-yellow-800">PEMBIAYAAN NETTO</td>
                                {{-- Perhitungan Pembiayaan Netto: Penerimaan Pembiayaan - Pengeluaran Pembiayaan --}}
                                <td class="py-3 px-4 text-right text-yellow-800">Rp
                                    {{ number_format($pembiayaan_netto, 0, ',', '.') }}</td>
                            </tr>

                            {{-- SISA LEBIH PEMBIAYAAN ANGGARAN --}}
                            <tr class="font-extrabold bg-green-200 border-b-4 border-green-800 text-lg">
                                <td colspan="2" class="py-4 px-4 text-right text-green-800">SISA LEBIH PEMBIAYAAN ANGGARAN
                                </td>
                                <td class="py-4 px-4 text-right text-green-800">Rp
                                    {{ number_format($sisa_lebih_pembiayaan_val, 0, ',', '.') }}</td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endsection