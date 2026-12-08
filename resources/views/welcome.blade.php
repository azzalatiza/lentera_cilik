{{-- Halaman Beranda Publik (Landing Page) | Query statistik & jadwal terdekat langsung didefinisikan di routes/web.php --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lentera Cilik — Sistem Informasi Posyandu & Tumbuh Kembang Anak Terpadu</title>
    <meta name="description" content="Platform digital Posyandu terintegrasi standar antropometri WHO dan Kemenkes RI. Pantau buku KMS digital, jadwal imunisasi, deteksi stunting, dan agenda Posyandu si kecil secara transparan.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8FAF8;
            color: #1E293B;
        }
        .kms-curve-gradient-boy {
            background: linear-gradient(180deg, rgba(56, 189, 248, 0.18) 0%, rgba(52, 72, 59, 0.05) 100%);
        }
        .kms-curve-gradient-girl {
            background: linear-gradient(180deg, rgba(244, 114, 182, 0.18) 0%, rgba(243, 183, 166, 0.05) 100%);
        }
        details summary::-webkit-details-marker {
            display: none;
        }

        /* Cegah outline / border hijau lime liar saat elemen diklik atau difokuskan */
        *:focus {
            outline: none;
        }
        *:focus-visible {
            outline: 2px solid #163323;
            outline-offset: 2px;
        }
        button, a, summary, [tabindex] {
            -webkit-tap-highlight-color: transparent;
        }
        button:focus, a:focus, summary:focus, div:focus {
            outline: none !important;
            box-shadow: none;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased bg-[#F8FAF8] text-[#1E293B]">

    <!-- ========================================================================= -->
    <!-- 1. TOP ANNOUNCEMENT BAR & EMERGENCY HOTLINE                                -->
    <!-- ========================================================================= -->
    <div class="bg-[#163323] text-white text-xs py-2 px-4 border-b border-[#244C36]">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-center sm:text-left">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-[#BAF817] text-[#163323] font-bold text-[10px] uppercase tracking-wide">
                    Standar Kemenkes RI
                </span>
                <span class="text-gray-200 text-[11px] sm:text-xs">
                    Rujukan Permenkes No. 2 Tahun 2020 & Standar Antropometri Anak WHO
                </span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-gray-300">
                <span class="hidden md:inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Posyandu Buka Setiap Bulan di RW Anda
                </span>
                <a href="#kalkulator" 
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#BAF817] hover:bg-[#A6E210] text-[#163323] font-extrabold text-[11px] transition shadow-xs group">
                    <svg class="w-3 h-3 text-[#163323] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Cek Status Balita Mandiri</span>
                    <svg class="w-3 h-3 text-[#163323] group-hover:translate-x-0.5 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. NAVBAR UTAMA                                                           -->
    <!-- ========================================================================= -->
    <header class="bg-white/90 backdrop-blur-md border-b border-[#E2EBE5] sticky top-0 z-50 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-bold shadow-md group-hover:scale-105 transition">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-xl tracking-tight text-[#0F2418] leading-none block">Lentera Cilik</span>
                    <span class="text-xs text-[#166534] font-semibold tracking-wide">Posyandu & Tumbuh Kembang</span>
                </div>
            </a>

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#163323] text-white font-bold text-xs hover:bg-[#102419] border-2 border-[#163323] transition shadow-md">
                        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard ({{ ucfirst(auth()->user()->role) }})</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center gap-2 px-3.5 sm:px-4.5 py-2.5 rounded-2xl border-2 border-[#163323]/25 bg-white hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] font-bold text-xs transition shadow-2xs group">
                        <svg class="w-4 h-4 text-[#166534] group-hover:scale-110 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk Petugas / Orang Tua</span>
                    </a>
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-2xl bg-[#163323] hover:bg-[#102419] border-2 border-[#163323] text-white font-bold text-xs transition shadow-md group">
                        <span>Daftar Akun Orang Tua</span>
                        <svg class="w-3.5 h-3.5 text-[#BAF817] group-hover:translate-x-0.5 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- 3. HERO SECTION (UPGRADED WITH INTERACTIVE KMS CARD & DUAL SAMPLE TOGGLE)   -->
    <!-- ========================================================================= -->
    <section class="relative pt-12 pb-20 overflow-hidden" id="kms-daring">
        <!-- Background decorative ambient circles -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#EDFBD3]/60 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 -right-24 w-96 h-96 bg-[#FEF2F2]/60 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Text Column -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EDFBD3] text-[#0F2418] text-xs font-bold border-2 border-[#163323]/20">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A] animate-pulse"></span>
                        <span>Sistem Informasi Terpadu Posyandu & KIA Digital</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#0F2418] leading-[1.15] tracking-tight">
                        Pantau Tumbuh Kembang Buah Hati, <span class="text-[#166534]">Cegah Stunting</span> Sejak Dini.
                    </h1>

                    <p class="text-sm sm:text-base text-[#334155] leading-relaxed max-w-2xl">
                        <strong>Lentera Cilik</strong> menghubungkan Orang Tua, Kader Posyandu, dan Puskesmas dalam satu ekosistem digital. Buku KIA & KMS daring menyajikan kurva pertumbuhan antropometri WHO, pemantauan status gizi (BB/U, TB/U, BB/TB), serta kelengkapan imunisasi si kecil secara transparan.
                    </p>

                    <!-- Quick CTA Buttons -->
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" 
                               class="px-7 py-3.5 rounded-2xl bg-[#163323] text-white font-bold text-sm hover:bg-[#102419] transition shadow-lg flex items-center gap-2">
                                <span>Buka Dashboard Utama</span>
                                <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" 
                               class="px-7 py-3.5 rounded-2xl bg-[#163323] text-white font-bold text-sm hover:bg-[#102419] transition shadow-lg flex items-center gap-2">
                                <span>Daftar Akun Orang Tua (Gratis)</span>
                                <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="#kalkulator" 
                               class="px-6 py-3.5 rounded-2xl bg-white border border-[#CBD5E1] text-[#0F2418] font-bold text-sm hover:bg-[#F8FAF8] transition shadow-xs flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>Cek Kalkulator Gizi</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Trust Stats Bar -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-[#E2EBE5]">
                        <div>
                            <span class="text-2xl sm:text-3xl font-extrabold text-[#0F2418] block">{{ $totalPosyandu ?? 15 }}</span>
                            <span class="text-xs text-[#475569] font-medium">Unit Posyandu Aktif</span>
                        </div>
                        <div>
                            <span class="text-2xl sm:text-3xl font-extrabold text-[#0F2418] block">{{ $totalBalita ?? 17 }}</span>
                            <span class="text-xs text-[#475569] font-medium">Balita Terdaftar</span>
                        </div>
                        <div>
                            <span class="text-2xl sm:text-3xl font-extrabold text-[#0F2418] block">{{ $totalImunisasi ?? 12 }}</span>
                            <span class="text-xs text-[#475569] font-medium">Vaksin Wajib Nasional</span>
                        </div>
                        <div>
                            <span class="text-2xl sm:text-3xl font-extrabold text-[#166534] block">100%</span>
                            <span class="text-xs text-[#475569] font-medium">Standar WHO & Kemenkes</span>
                        </div>
                    </div>
                </div>

                <!-- Right Visual Column: Upgraded Interactive KMS Card Mockup -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-2xl border-2 border-[#163323]/25 relative transition-all">
                        
                        <!-- Explanation Banner & Toggle Buttons -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between pb-3 border-b-2 border-[#163323]/20">
                                <div>
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#166534] block">Pratinjau Interaktif Buku KIA</span>
                                    <h3 class="font-extrabold text-sm text-[#0F2418]">Buku KMS Daring Si Kecil</h3>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-[#EDFBD3] text-[#0F2418] text-[10px] font-bold border border-[#163323]/20">
                                    Simulasi Resmi
                                </span>
                            </div>

                            <!-- Selector: Laki-laki (KMS Biru) vs Perempuan (KMS Pink) -->
                            <div class="flex items-center gap-2 mt-3 p-1 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/20">
                                <button type="button" id="tabBoy" onclick="switchKmsPreview('boy')" 
                                        class="flex-1 py-1.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-[#163323] text-white shadow-xs">
                                    <span>👦 Balita Laki-Laki</span>
                                    <span class="text-[10px] px-1.5 py-0.2 rounded-md bg-white/20">KMS Biru</span>
                                </button>
                                <button type="button" id="tabGirl" onclick="switchKmsPreview('girl')" 
                                        class="flex-1 py-1.5 px-3 rounded-xl text-xs font-semibold text-[#475569] hover:text-[#0F2418] transition flex items-center justify-center gap-1.5">
                                    <span>👧 Balita Perempuan</span>
                                    <span class="text-[10px] px-1.5 py-0.2 rounded-md bg-[#FEF2F2] text-[#DC2626]">KMS Pink</span>
                                </button>
                            </div>
                        </div>

                        <!-- Card Header Profile Information -->
                        <div class="flex items-start justify-between gap-3 p-3.5 rounded-2xl transition-all" id="kmsHeaderBox" style="background-color: #F0F9FF; border: 2px solid #BAE6FD;">
                            <div class="flex items-center gap-3">
                                <div id="kmsAvatar" class="w-12 h-12 rounded-2xl flex items-center justify-center font-extrabold text-lg text-white shadow-md bg-[#0284C7]">
                                    B
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 id="kmsNama" class="font-bold text-sm text-[#0C4A6E]">Muhammad Bilal Al-Fatih</h4>
                                        <span id="kmsBadgeJk" class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-[#BAE6FD] text-[#0369A1]">Laki-laki</span>
                                    </div>
                                    <p id="kmsSub" class="text-[11px] text-[#0369A1] mt-0.5">Usia: <strong>18 Bulan</strong> • Posyandu Melati 01</p>
                                </div>
                            </div>
                            <span id="kmsStatusGizi" class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#DCFCE7] text-[#15803D]">
                                Gizi Baik
                            </span>
                        </div>

                        <!-- Mini Measurement Stats 4 Kolom -->
                        <div class="grid grid-cols-4 gap-2 py-3.5 text-center">
                            <div class="p-2.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-2 border-t-[#163323] shadow-xs">
                                <span class="text-[9px] text-[#475569] uppercase font-bold block">Berat</span>
                                <span id="kmsBb" class="text-xs sm:text-sm font-extrabold text-[#0F2418]">11.20 kg</span>
                            </div>
                            <div class="p-2.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-2 border-t-[#163323] shadow-xs">
                                <span class="text-[9px] text-[#475569] uppercase font-bold block">Tinggi</span>
                                <span id="kmsTb" class="text-xs sm:text-sm font-extrabold text-[#0F2418]">83.5 cm</span>
                            </div>
                            <div class="p-2.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-2 border-t-[#163323] shadow-xs">
                                <span class="text-[9px] text-[#475569] uppercase font-bold block">Status TB/U</span>
                                <span id="kmsStatusTb" class="text-[11px] font-extrabold text-[#15803D]">Normal</span>
                            </div>
                            <div class="p-2.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-2 border-t-[#163323] shadow-xs">
                                <span class="text-[9px] text-[#475569] uppercase font-bold block">LiLA / LK</span>
                                <span id="kmsLila" class="text-[11px] font-extrabold text-[#0F2418]">15 / 47 cm</span>
                            </div>
                        </div>

                        <!-- Realistis KMS Growth Chart Visualizer with Standard Kemenkes Ribbons -->
                        <div class="p-4 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 space-y-2 shadow-xs">
                            <div class="flex items-center justify-between text-xs font-bold text-[#0F2418]">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#15803D]"></span>
                                    <span>Pita KMS: Naik Mengikuti Jalur</span>
                                </div>
                                <span id="kmsKenaikanStatus" class="text-[11px] font-bold text-[#15803D] bg-[#DCFCE7] px-2 py-0.5 rounded-md border border-[#15803D]/30">
                                    Kategori N (Naik)
                                </span>
                            </div>

                            <!-- SVG Curve representation with Kemenkes ribbon bands -->
                            <div class="relative w-full h-32 rounded-xl bg-white border-2 border-[#163323]/20 overflow-hidden p-2 flex flex-col justify-between">
                                <!-- Ribbon background zones (Standard Kemenkes KMS) -->
                                <div class="absolute inset-0 opacity-15 pointer-events-none flex flex-col">
                                    <div class="h-1/4 bg-yellow-400" title="Batas Atas +2SD"></div>
                                    <div class="h-2/4 bg-emerald-500" title="Pita Hijau Ideal"></div>
                                    <div class="h-1/4 bg-red-400" title="Garis Merah (BGM)"></div>
                                </div>

                                <!-- SVG Growth Path -->
                                <svg viewBox="0 0 400 120" class="w-full h-full relative z-10 overflow-visible" preserveAspectRatio="none">
                                    <!-- Median Guide Line -->
                                    <path d="M 20,95 Q 120,70 200,50 T 380,25" fill="none" stroke="#84CC16" stroke-width="2" stroke-dasharray="4,4" />
                                    
                                    <!-- Dynamic Child Growth Line -->
                                    <path id="svgCurvePath" d="M 20,92 L 100,75 L 180,60 L 260,48 L 340,36" 
                                          fill="none" stroke="#0284C7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                    
                                    <!-- Dot Plottings -->
                                    <circle id="dot0" cx="20" cy="92" r="4.5" fill="#0284C7" stroke="#ffffff" stroke-width="2" />
                                    <circle id="dot1" cx="100" cy="75" r="4.5" fill="#0284C7" stroke="#ffffff" stroke-width="2" />
                                    <circle id="dot2" cx="180" cy="60" r="4.5" fill="#0284C7" stroke="#ffffff" stroke-width="2" />
                                    <circle id="dot3" cx="260" cy="48" r="4.5" fill="#0284C7" stroke="#ffffff" stroke-width="2" />
                                    <circle id="dot4" cx="340" cy="36" r="6" fill="#163323" stroke="#ffffff" stroke-width="2" class="animate-pulse" />
                                </svg>

                                <!-- Age Month Labels -->
                                <div class="flex justify-between text-[10px] font-semibold text-[#475569] pt-1 px-1 border-t border-[#E2EBE5] relative z-10 bg-white/70">
                                    <span>Lahir</span>
                                    <span>3 Bln</span>
                                    <span>6 Bln</span>
                                    <span>12 Bln</span>
                                    <span class="font-bold text-[#0F2418]">Kini</span>
                                </div>
                            </div>
                        </div>

                        <!-- Immunization Alert & Supplementary Nutrition Badge -->
                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            <div class="p-2.5 rounded-2xl bg-[#FEF2F2] border border-[#FCA5A5] flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#DC2626] flex-shrink-0"></span>
                                <div class="truncate">
                                    <span class="text-[10px] text-[#475569] block">Vaksin Berikutnya</span>
                                    <strong id="kmsNextVaccine" class="text-[#0F2418] text-[11px] font-bold">DPT-HB-Hib Lanjutan</strong>
                                </div>
                            </div>

                            <div class="p-2.5 rounded-2xl bg-[#EDFBD3] border border-[#163323]/20 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A] flex-shrink-0"></span>
                                <div class="truncate">
                                    <span class="text-[10px] text-[#475569] block">Pemberian Rutin</span>
                                    <strong id="kmsSuplemen" class="text-[#0F2418] text-[11px] font-bold">Vitamin A Merah + Cacing</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Footnote Explaining the Source -->
                        <div class="mt-3 text-center">
                            <p class="text-[11px] text-[#475569]">
                                💡 <em>Buku KMS otomatis terisi setiap balita melakukan penimbangan di meja Posyandu.</em>
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. ALUR PELAYANAN 5 MEJA POSYANDU TERPADU                                  -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-white border-y border-[#E2EBE5]" id="alur-5-meja">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block mb-2">Standarisasi Layanan Nasional</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F2418]">Alur Pelayanan 5 Meja Posyandu Digital</h2>
                <p class="text-xs sm:text-sm text-[#475569] mt-3 leading-relaxed">
                    Setiap sesi Posyandu menjalankan 5 langkah terpadu untuk memastikan kesehatan ibu hamil dan tumbuh kembang balita terpantau secara holistik dan tercatat langsung ke sistem.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 relative">
                <!-- Meja 1 -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] flex flex-col justify-between hover:shadow-lg transition group shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-extrabold text-lg mb-4 group-hover:scale-110 transition shadow-xs">
                            1
                        </div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block mb-1">Meja Pertama</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Pendaftaran & Identitas</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Pencatatan NIK, No. KK, buku KIA fisik, serta verifikasi balita atau ibu hamil yang hadir pada hari kegiatan.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#166534]">
                        Presensi Digital Sekali Klik
                    </div>
                </div>

                <!-- Meja 2 -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] flex flex-col justify-between hover:shadow-lg transition group shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#BAF817] text-[#163323] flex items-center justify-center font-extrabold text-lg mb-4 group-hover:scale-110 transition shadow-xs">
                            2
                        </div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block mb-1">Meja Kedua</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Penimbangan & Antropometri</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Pengukuran berat badan (baby scale/dacin), panjang atau tinggi badan, lingkar kepala (LK), dan lingkar lengan atas (LiLA).
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#0F2418]">
                        Alat Terkalibrasi Standar Kemenkes
                    </div>
                </div>

                <!-- Meja 3 -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] flex flex-col justify-between hover:shadow-lg transition group shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-extrabold text-lg mb-4 group-hover:scale-110 transition shadow-xs">
                            3
                        </div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block mb-1">Meja Ketiga</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Pencatatan KMS Digital</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Input hasil ke Lentera Cilik. Sistem menghitung otomatis Z-Score WHO untuk BB/U, TB/U (Stunting), dan BB/TB (Wasting).
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#166534]">
                        Deteksi Dini Stunting Instan
                    </div>
                </div>

                <!-- Meja 4 -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] flex flex-col justify-between hover:shadow-lg transition group shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#BAF817] text-[#163323] flex items-center justify-center font-extrabold text-lg mb-4 group-hover:scale-110 transition shadow-xs">
                            4
                        </div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block mb-1">Meja Keempat</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Layanan & Imunisasi</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Pemberian vaksin imunisasi rutin wajib nasional oleh tenaga kesehatan, kapsul Vitamin A biru/merah, dan obat cacing berkala.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#0F2418]">
                        Didampingi Bidan / Nakes Puskesmas
                    </div>
                </div>

                <!-- Meja 5 -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] flex flex-col justify-between hover:shadow-lg transition group shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-extrabold text-lg mb-4 group-hover:scale-110 transition shadow-xs">
                            5
                        </div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block mb-1">Meja Kelima</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Edukasi Gizi & PMT</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Konseling gizi seimbang, MPASI kaya protein hewani, serta pembagian Pemberian Makanan Tambahan (PMT) bergizi tinggi.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#166534]">
                        Pemberdayaan Orang Tua Sehat
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. INTERACTIVE LIVE CALCULATOR: CEK STATUS GIZI & STUNTING BALITA         -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-[#F8FAF8]" id="kalkulator">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border-2 border-[#163323]/25 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    
                    <!-- Left: Form Input -->
                    <div class="lg:col-span-6 space-y-5">
                        <div>
                            <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block mb-1">Alat Interaktif Mandiri</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F2418]">
                                Kalkulator Cepat Status Tumbuh Kembang Si Kecil
                            </h2>
                            <p class="text-xs text-[#475569] mt-2">
                                Masukkan usia dan ukuran tubuh anak untuk melihat estimasi status antropometri sesuai standar Permenkes No. 2 Tahun 2020.
                            </p>
                        </div>

                        <form id="calcForm" onsubmit="event.preventDefault(); hitungStatusMandiri();" class="space-y-4">
                            <!-- Jenis Kelamin -->
                            <div>
                                <label class="text-xs font-bold text-[#0F2418] block mb-1.5">Jenis Kelamin Anak</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center gap-2.5 p-3.5 rounded-2xl border-2 border-[#163323]/30 bg-white cursor-pointer hover:border-[#163323] hover:bg-[#EDFBD3]/40 transition shadow-xs">
                                        <input type="radio" name="calcJk" value="L" checked class="text-[#0F2418] focus:ring-0">
                                        <span class="text-xs font-bold text-[#0F2418]">👦 Laki-laki</span>
                                    </label>
                                    <label class="flex items-center gap-2.5 p-3.5 rounded-2xl border-2 border-[#163323]/30 bg-white cursor-pointer hover:border-[#163323] hover:bg-[#EDFBD3]/40 transition shadow-xs">
                                        <input type="radio" name="calcJk" value="P" class="text-[#0F2418] focus:ring-0">
                                        <span class="text-xs font-bold text-[#0F2418]">👧 Perempuan</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Usia & Cara Ukur -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="calcUsia" class="text-xs font-bold text-[#0F2418] block mb-1.5">Usia Balita (Bulan)</label>
                                    <input type="number" inputmode="numeric" id="calcUsia" value="12" min="0" max="60" required
                                           class="w-full px-4 py-2.5 rounded-2xl border-2 border-[#163323]/25 text-sm font-semibold text-[#0F2418] focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20 bg-white transition shadow-2xs">
                                    <span class="text-[10px] text-[#475569]">Rentang 0 s.d 60 bulan</span>
                                </div>
                                <div>
                                    <label for="calcCaraUkur" class="text-xs font-bold text-[#0F2418] block mb-1.5">Posisi Pengukuran Tinggi</label>
                                    <select id="calcCaraUkur" class="w-full px-4 py-2.5 rounded-2xl border-2 border-[#163323]/25 text-sm font-semibold text-[#0F2418] focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20 bg-white transition shadow-2xs">
                                        <option value="terlentang" selected>Telentang (Panjang Badan, &lt; 24 bln)</option>
                                        <option value="berdiri">Berdiri (Tinggi Badan, &ge; 24 bln)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Berat & Tinggi Badan -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="calcBb" class="text-xs font-bold text-[#0F2418] block mb-1.5">Berat Badan (kg)</label>
                                    <input type="number" step="any" inputmode="decimal" id="calcBb" value="9.6" min="1" max="40" required
                                           class="w-full px-4 py-2.5 rounded-2xl border-2 border-[#163323]/25 text-sm font-semibold text-[#0F2418] focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20 bg-white transition shadow-2xs">
                                </div>
                                <div>
                                    <label for="calcTb" class="text-xs font-bold text-[#0F2418] block mb-1.5">Tinggi / Panjang Badan (cm)</label>
                                    <input type="number" step="any" inputmode="decimal" id="calcTb" value="75.7" min="40" max="130" required
                                           class="w-full px-4 py-2.5 rounded-2xl border-2 border-[#163323]/25 text-sm font-semibold text-[#0F2418] focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20 bg-white transition shadow-2xs">
                                </div>
                            </div>

                            <button type="submit" 
                                    class="w-full py-3.5 px-6 rounded-2xl bg-[#BAF817] text-[#163323] font-black text-sm hover:bg-[#A6E210] border-2 border-[#163323] transition shadow-md flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>Hitung Estimasi Status Antropometri</span>
                            </button>
                        </form>
                    </div>

                    <!-- Right: Live Result Card -->
                    <div class="lg:col-span-6">
                        <div class="p-6 sm:p-8 rounded-3xl bg-[#F8FAF8] border-2 border-[#163323]/25 space-y-5 shadow-sm">
                            <div class="flex items-center justify-between pb-3 border-b-2 border-[#163323]/20">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-[#166534] block">Hasil Estimasi Z-Score</span>
                                    <h4 class="font-extrabold text-base text-[#0F2418]">Ringkasan Status Gizi Balita</h4>
                                </div>
                                <span id="calcOverallBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-[#DCFCE7] text-[#15803D] border border-[#15803D]/30 shadow-2xs">
                                    Pertumbuhan Optimal
                                </span>
                            </div>

                            <!-- 3 Indikator Utama -->
                            <div class="space-y-3">
                                <!-- 1. BB/U -->
                                <div class="p-4 rounded-2xl bg-white border-2 border-[#163323]/25 border-l-4 border-l-[#163323] flex items-center justify-between shadow-xs hover:border-[#163323] transition">
                                    <div>
                                        <span class="text-[11px] font-bold text-[#0F2418] block">Berat Badan menurut Usia (BB/U)</span>
                                        <span class="text-[10px] text-[#475569]">Indikator Underweight / Berat Kurang</span>
                                    </div>
                                    <div class="text-right">
                                        <span id="resBbU" class="px-2.5 py-1 rounded-xl text-xs font-bold bg-[#DCFCE7] text-[#15803D] inline-block">
                                            Berat Badan Normal
                                        </span>
                                        <span id="resZBbU" class="text-[10px] text-[#475569] block mt-0.5">Z-Score: 0.00 SD</span>
                                    </div>
                                </div>

                                <!-- 2. TB/U (Stunting) -->
                                <div class="p-4 rounded-2xl bg-white border-2 border-[#163323]/25 border-l-4 border-l-[#163323] flex items-center justify-between shadow-xs hover:border-[#163323] transition">
                                    <div>
                                        <span class="text-[11px] font-bold text-[#0F2418] block">Tinggi Badan menurut Usia (TB/U)</span>
                                        <span class="text-[10px] text-[#475569]">Deteksi Dini Stunting / Perawakan</span>
                                    </div>
                                    <div class="text-right">
                                        <span id="resTbU" class="px-2.5 py-1 rounded-xl text-xs font-bold bg-[#DCFCE7] text-[#15803D] inline-block">
                                            Normal (Bebas Stunting)
                                        </span>
                                        <span id="resZTbU" class="text-[10px] text-[#475569] block mt-0.5">Z-Score: 0.00 SD</span>
                                    </div>
                                </div>

                                <!-- 3. BB/TB (Wasting) -->
                                <div class="p-4 rounded-2xl bg-white border-2 border-[#163323]/25 border-l-4 border-l-[#163323] flex items-center justify-between shadow-xs hover:border-[#163323] transition">
                                    <div>
                                        <span class="text-[11px] font-bold text-[#0F2418] block">Berat menurut Tinggi Badan (BB/TB)</span>
                                        <span class="text-[10px] text-[#475569]">Indikator Kurus (Wasting) & Gizi Akut</span>
                                    </div>
                                    <div class="text-right">
                                        <span id="resBbTb" class="px-2.5 py-1 rounded-xl text-xs font-bold bg-[#DCFCE7] text-[#15803D] inline-block">
                                            Gizi Baik
                                        </span>
                                        <span id="resZBbTb" class="text-[10px] text-[#475569] block mt-0.5">Z-Score: 0.00 SD</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Saran & Rekomendasi Medis Ringan -->
                            <div class="p-4 rounded-2xl bg-white border-2 border-[#163323]/25 border-l-4 border-l-[#163323] shadow-xs">
                                <h5 class="text-xs font-bold text-[#0F2418] mb-1 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Rekomendasi Kader & Posyandu:</span>
                                </h5>
                                <p id="resSaran" class="text-[11px] text-[#334155] leading-relaxed">
                                    Pertumbuhan si kecil berada dalam jalur kurva hijau ideal standar WHO. Lanjutkan pemberian makanan bergizi dengan gizi seimbang, cukupi protein hewani (telur, ikan, daging), serta bawa selalu si kecil ke Posyandu setiap bulan.
                                </p>
                            </div>

                            <p class="text-[10px] text-[#475569] italic text-center">
                                *Hasil kalkulator ini merupakan simulasi skrining awal. Diagnosa resmi ditegakkan oleh tenaga kesehatan / dokter di Posyandu dan Puskesmas.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. EDUKASI STANDAR ANTROPOMETRI & PITA WARNA KMS KEMENKES RI               -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-white border-b border-[#E2EBE5]" id="fitur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block mb-2">Panduan Orang Tua & Kader</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F2418]">Cara Membaca Kurva & Pita Warna KMS</h2>
                <p class="text-xs sm:text-sm text-[#475569] mt-3 leading-relaxed">
                    Kartu Menuju Sehat (KMS) bukan sekadar lembar timbang, melainkan alat peringatan dini untuk memastikan arah pertumbuhan anak tidak mendatar atau memotong garis bahaya.
                </p>
            </div>

            <!-- Grid 4 Konsep Inti KMS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Pita Hijau -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#15803D]/40 border-t-4 border-t-[#15803D] flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#DCFCE7] text-[#15803D] flex items-center justify-center font-extrabold text-lg mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase text-[#15803D] block mb-1">Zona Hijau</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Pertumbuhan Ideal</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Titik berat badan berada di pita hijau (antara -2 SD sampai +1 SD). Berat anak bertambah setiap bulan mengikuti lekukan garis pertumbuhan.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#15803D]">
                        Status: Gizi Baik & Optimal
                    </div>
                </div>

                <!-- Konsep N (Naik) vs T (Tidak Naik) -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#D97706]/40 border-t-4 border-t-[#F59E0B] flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#FEF08A] text-[#854D0E] flex items-center justify-center font-extrabold text-lg mb-4">
                            <span class="text-base font-black">N / T</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase text-[#854D0E] block mb-1">Pola Kenaikan</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Arti Huruf N dan T</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            <strong>N (Naik)</strong>: BB bertambah sesuai kenaikan berat minimal (KBM).<br>
                            <strong>T (Tidak Naik)</strong>: BB tetap, turun, atau naik tapi kurang dari target KBM bulanannya.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#854D0E]">
                        Evaluasi KBM Tiap Bulan
                    </div>
                </div>

                <!-- Bahaya 2T (Tanda Bahaya Stunting) -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#DC2626]/40 border-t-4 border-t-[#DC2626] flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#FEE2E2] text-[#DC2626] flex items-center justify-center font-extrabold text-lg mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase text-[#DC2626] block mb-1">Peringatan Kritis</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Bahaya 2T (2 Kali Tidak Naik)</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Jika berat badan anak 2 kali berturut-turut tidak naik (2T), anak mengalami <em>growth faltering</em> (gagal tumbuh) dan wajib segera dirujuk ke Puskesmas.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#DC2626]">
                        Wajib Rujuk Intervensi Puskesmas
                    </div>
                </div>

                <!-- Bawah Garis Merah (BGM) -->
                <div class="p-6 rounded-3xl bg-[#F8FAF8] border-2 border-[#991B1B]/40 border-t-4 border-t-[#991B1B] flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#FEE2E2] text-[#991B1B] flex items-center justify-center font-extrabold text-lg mb-4">
                            <span class="text-sm font-black">BGM</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase text-[#991B1B] block mb-1">Garis Waspada</span>
                        <h3 class="font-bold text-base text-[#0F2418] mb-2">Bawah Garis Merah (BGM)</h3>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            BGM menunjukkan berat badan berada di bawah -3 SD. Perlu pemeriksaan dokter untuk menyingkirkan infeksi tuberkulosis, anemia, atau gizi buruk.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] font-semibold text-[#991B1B]">
                        Tata Laksana Medis Terintegrasi
                    </div>
                </div>

            </div>

            <!-- Tabel 4 Indikator Antropometri Kemenkes -->
            <div class="mt-12 bg-[#F8FAF8] rounded-3xl p-6 sm:p-8 border-2 border-[#163323]/25 shadow-xs">
                <h3 class="font-bold text-lg text-[#0F2418] mb-4 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#BAF817]"></span>
                    <span>Tabel Indikator Standar Antropometri Anak (Permenkes No. 2 Tahun 2020)</span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs bg-white rounded-2xl overflow-hidden border-2 border-[#163323]/25">
                        <thead>
                            <tr class="bg-[#163323] text-white">
                                <th class="p-3.5">Indeks Antropometri</th>
                                <th class="p-3.5">Z-Score (SD)</th>
                                <th class="p-3.5">Kategori Status Gizi</th>
                                <th class="p-3.5">Tindakan / Intervensi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2EBE5] text-[#334155]">
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="p-3.5 font-bold text-[#0F2418]">BB/U (Berat menurut Usia)</td>
                                <td class="p-3.5">-2 SD s/d +1 SD</td>
                                <td class="p-3.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#EDFBD3] border border-[#A6E210] text-[#0F2418] font-bold">Berat Badan Normal</span></td>
                                <td class="p-3.5">Pertahankan pola makan gizi seimbang dan ASI/MPASI.</td>
                            </tr>
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="p-3.5 font-bold text-[#0F2418]">TB/U (Tinggi menurut Usia)</td>
                                <td class="p-3.5">&lt; -2 SD s/d -3 SD</td>
                                <td class="p-3.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FEF08A] border border-[#FACC15] text-[#854D0E] font-bold">Pendek (Stunted)</span></td>
                                <td class="p-3.5">Intervensi protein hewani intensif, cek sanitasi & rujukan dokter anak.</td>
                            </tr>
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="p-3.5 font-bold text-[#0F2418]">TB/U (Tinggi menurut Usia)</td>
                                <td class="p-3.5">&lt; -3 SD</td>
                                <td class="p-3.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FEE2E2] border border-[#F87171] text-[#991B1B] font-bold">Sangat Pendek (Severely Stunted)</span></td>
                                <td class="p-3.5">Rujukan segera ke RSUD / Dokter Spesialis Anak untuk terapi komprehensif.</td>
                            </tr>
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="p-3.5 font-bold text-[#0F2418]">BB/TB (Berat menurut Tinggi)</td>
                                <td class="p-3.5">&lt; -2 SD s/d -3 SD</td>
                                <td class="p-3.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FEF2F2] border border-[#FCA5A5] text-[#991B1B] font-bold">Gizi Kurang (Wasted)</span></td>
                                <td class="p-3.5">Pemberian Makanan Tambahan Pemulihan (PMT-P) berbasis pangan lokal.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. ROADMAP IMUNISASI RUTIN LENGKAP KEMENKES RI (0 - 24 BULAN)              -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-[#F8FAF8]" id="imunisasi">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block mb-2">Benteng Perlindungan Buah Hati</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F2418]">Jadwal Imunisasi Rutin Lengkap Nasional</h2>
                <p class="text-xs sm:text-sm text-[#475569] mt-3 leading-relaxed">
                    Sesuai ketetapan Program Imunisasi Nasional Kementerian Kesehatan RI. Vaksin melindungi buah hati dari berbagai penyakit berbahaya yang dapat dicegah dengan imunisasi (PD3I).
                </p>
            </div>

            <!-- Timeline Vaksin Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- 0 Bulan -->
                <div class="p-5 rounded-3xl bg-white border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Usia 0 Bulan</span>
                            <span class="text-[10px] text-[#166534] font-bold">Wajib &lt; 24 Jam</span>
                        </div>
                        <h4 class="font-bold text-base text-[#0F2418] mb-1">Hepatitis B (HB-0)</h4>
                        <p class="text-xs text-[#475569] mb-3">Diberikan sesaat setelah bayi lahir</p>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Mencegah penularan virus Hepatitis B vertikal dari ibu ke bayi yang dapat merusak organ hati dan memicu sirosis di masa dewasa.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] text-[#0F2418] font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                        <span>Suntikan Paha Kanan</span>
                    </div>
                </div>

                <!-- 1 Bulan -->
                <div class="p-5 rounded-3xl bg-white border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Usia 1 Bulan</span>
                            <span class="text-[10px] text-[#166534] font-bold">2 Jenis Vaksin</span>
                        </div>
                        <h4 class="font-bold text-base text-[#0F2418] mb-1">BCG & Polio Tetes 1</h4>
                        <p class="text-xs text-[#475569] mb-3">Bacillus Calmette-Guérin + bOPV 1</p>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Vaksin BCG mencegah Tuberkulosis berat (meningitis TBC dan TBC milier). Polio tetes 1 memberikan kekebalan mukosa usus terhadap kelumpuhan polio.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] text-[#0F2418] font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                        <span>Intrakutan Lengan Kanan + Tetes</span>
                    </div>
                </div>

                <!-- 2 - 4 Bulan -->
                <div class="p-5 rounded-3xl bg-white border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Usia 2, 3, 4 Bulan</span>
                            <span class="text-[10px] text-[#166534] font-bold">Pentabio & PCV</span>
                        </div>
                        <h4 class="font-bold text-base text-[#0F2418] mb-1">DPT-HB-Hib, Polio, PCV & RV</h4>
                        <p class="text-xs text-[#475569] mb-3">Dosis Primer Bertahap</p>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Mencegah Difteri, Pertusis (batuk 100 hari), Tetanus, Radang Paru Pneumonia (PCV), Polio Suntik (IPV), serta Diare Rotavirus akut.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] text-[#0F2418] font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                        <span>Perlindungan Komprehensif</span>
                    </div>
                </div>

                <!-- 9 - 18 Bulan -->
                <div class="p-5 rounded-3xl bg-white border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Usia 9 & 18 Bulan</span>
                            <span class="text-[10px] text-[#166534] font-bold">Campak & Booster</span>
                        </div>
                        <h4 class="font-bold text-base text-[#0F2418] mb-1">Campak-Rubella & Booster</h4>
                        <p class="text-xs text-[#475569] mb-3">MR 1, Booster DPT & MR Lanjutan</p>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            Mencegah radang otak campak, kebutaan, dan kecacatan janin rubella. Diberikan suntikan booster pada 18 bulan untuk kekebalan jangka panjang.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2EBE5] text-[11px] text-[#0F2418] font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                        <span>Sertifikat Imunisasi Lengkap</span>
                    </div>
                </div>

            </div>

            <!-- Informasi Suplementasi Vitamin A & Obat Cacing -->
            <div class="mt-8 p-6 rounded-3xl bg-white border-2 border-[#163323]/25 border-l-4 border-l-[#163323] shadow-xs flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-[#FEF2F2] text-[#DC2626] flex items-center justify-center font-bold text-2xl flex-shrink-0">
                        💊
                    </div>
                    <div>
                        <h4 class="font-bold text-sm sm:text-base text-[#0F2418]">Bulan Kapsul Vitamin A & Pemberian Obat Cacing</h4>
                        <p class="text-xs text-[#475569] mt-0.5">
                            Setiap bulan <strong>Februari</strong> dan <strong>Agustus</strong>: Kapsul Biru (100.000 IU untuk bayi 6-11 bulan), Kapsul Merah (200.000 IU untuk anak 12-59 bulan), serta obat cacing albendazole gratis di Posyandu.
                        </p>
                    </div>
                </div>
                <a href="#jadwal" class="px-5 py-2.5 rounded-2xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition whitespace-nowrap">
                    Lihat Jadwal Posyandu Terdekat &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 8. GERAKAN 1000 HARI PERTAMA KEHIDUPAN (1000 HPK)                          -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-white border-b border-[#E2EBE5]" id="1000-hpk">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <!-- Section Header yang Bersih & Lapang -->
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#EDFBD3] border-2 border-[#163323]/20 text-[#0F2418] text-xs font-bold shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-[#16A34A] animate-pulse"></span>
                    <span>Periode Emas Pertumbuhan • 1000 Hari Pertama Kehidupan (1000 HPK)</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F2418] tracking-tight leading-tight">
                    Mengapa 1000 Hari Pertama Sangat Menentukan Masa Depan Anak?
                </h2>
                <p class="text-xs sm:text-sm text-[#334155] leading-relaxed">
                    Rentang sejak awal kehamilan hingga anak berusia 2 tahun merupakan <strong>periode emas (golden window)</strong> di mana 80% kapasitas otak manusia terbentuk. Pencegahan stunting terbaik harus tuntas di fase ini.
                </p>
            </div>

            <!-- 4 Kartu Metrik Kunci (Simetris & Bersih dalam 1 Baris Horizontal) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Metrik 1: Otak -->
                <div class="p-5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] transition-all duration-150 shadow-xs select-none">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#166534]">Perkembangan</span>
                        <span class="text-xl">🧠</span>
                    </div>
                    <span class="text-3xl font-black text-[#0F2418] block tracking-tight">80%</span>
                    <span class="text-xs font-bold text-[#163323] block mt-0.5">Jaringan Otak</span>
                    <p class="text-[11px] text-[#475569] mt-1 leading-snug">Selesai terbentuk sempurna sebelum usia 2 tahun.</p>
                </div>

                <!-- Metrik 2: Target -->
                <div class="p-5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] transition-all duration-150 shadow-xs select-none">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#166534]">Target Nasional</span>
                        <span class="text-xl">🎯</span>
                    </div>
                    <span class="text-3xl font-black text-[#166534] block tracking-tight">&lt; 14%</span>
                    <span class="text-xs font-bold text-[#163323] block mt-0.5">Prevalensi Stunting</span>
                    <p class="text-[11px] text-[#475569] mt-1 leading-snug">Target nasional percepatan penurunan stunting.</p>
                </div>

                <!-- Metrik 3: Protein Hewani -->
                <div class="p-5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] transition-all duration-150 shadow-xs select-none">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#166534]">Nutrisi Harian</span>
                        <span class="text-xl">🥚</span>
                    </div>
                    <span class="text-3xl font-black text-[#0F2418] block tracking-tight">2 Butir</span>
                    <span class="text-xs font-bold text-[#163323] block mt-0.5">Telur / Hari</span>
                    <p class="text-[11px] text-[#475569] mt-1 leading-snug">Asupan asam amino esensial pacu hormon IGF-1.</p>
                </div>

                <!-- Metrik 4: Posyandu -->
                <div class="p-5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] transition-all duration-150 shadow-xs select-none">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#166534]">Pemantauan Rutin</span>
                        <span class="text-xl">⚖️</span>
                    </div>
                    <span class="text-3xl font-black text-[#0F2418] block tracking-tight">12x</span>
                    <span class="text-xs font-bold text-[#163323] block mt-0.5">Timbang Setahun</span>
                    <p class="text-[11px] text-[#475569] mt-1 leading-snug">Rutin tiap bulan di Posyandu untuk deteksi 2T.</p>
                </div>

            </div>

            <!-- 3 Langkah Emas 1000 HPK (Fase Perjalanan Terstruktur Tanpa Kotak Bertumpuk) -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#0F2418]">3 Tahapan Kritis 1000 Hari Emas</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Panduan praktis langkah pengasuhan dan asupan gizi setiap fase:</p>
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold border border-[#163323]">
                        <span>Total 1000 Hari Emas</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    
                    <!-- Fase 1: Kehamilan -->
                    <div class="p-6 rounded-3xl bg-white border-2 border-[#163323]/25 hover:border-[#163323] transition shadow-xs flex flex-col justify-between select-none">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Tahap 1</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#EDFBD3] border border-[#163323]/20 text-[#0F2418] text-[10px] font-extrabold">270 Hari Kehamilan</span>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] border border-[#163323]/20 text-[#163323] flex items-center justify-center mb-3.5 text-2xl font-bold">
                                🤰
                            </div>
                            <h4 class="font-extrabold text-base text-[#0F2418] mb-1.5">Masa Kehamilan (Janin)</h4>
                            <p class="text-xs text-[#475569] leading-relaxed mb-4">
                                Fondasi awal pembentukan sel otak dan organ tubuh janin dalam rahim ibu.
                            </p>
                            
                            <ul class="space-y-2 text-xs text-[#334155] border-t border-[#E2EBE5] pt-3.5">
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Konsumsi min. 90 Tablet Tambah Darah (TTD)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Pemeriksaan kehamilan (ANC) min. 6 kali</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Penuhi gizi ibu: ikan, telur, sayur & asam folat</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Fase 2: 0-6 Bulan -->
                    <div class="p-6 rounded-3xl bg-white border-2 border-[#163323]/25 hover:border-[#163323] transition shadow-xs flex flex-col justify-between select-none">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Tahap 2</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#EDFBD3] border border-[#163323]/20 text-[#0F2418] text-[10px] font-extrabold">180 Hari Pertama</span>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] border border-[#163323]/20 text-[#163323] flex items-center justify-center mb-3.5 text-2xl font-bold">
                                🍼
                            </div>
                            <h4 class="font-extrabold text-base text-[#0F2418] mb-1.5">Usia 0 – 6 Bulan</h4>
                            <p class="text-xs text-[#475569] leading-relaxed mb-4">
                                ASI adalah nutrisi dan imunisasi alami terbaik yang melindungi usus bayi.
                            </p>
                            
                            <ul class="space-y-2 text-xs text-[#334155] border-t border-[#E2EBE5] pt-3.5">
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Inisiasi Menyusu Dini (IMD) segera setelah lahir</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>ASI Eksklusif tanpa susu formula/air putih</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Imunisasi dasar lengkap: HB-0, BCG, dan Polio</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Fase 3: 6-24 Bulan -->
                    <div class="p-6 rounded-3xl bg-white border-2 border-[#163323]/25 hover:border-[#163323] transition shadow-xs flex flex-col justify-between select-none">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 rounded-full bg-[#163323] text-white text-[11px] font-bold">Tahap 3</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#EDFBD3] border border-[#163323]/20 text-[#0F2418] text-[10px] font-extrabold">550 Hari Terakhir</span>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] border border-[#163323]/20 text-[#163323] flex items-center justify-center mb-3.5 text-2xl font-bold">
                                🥣
                            </div>
                            <h4 class="font-extrabold text-base text-[#0F2418] mb-1.5">Usia 6 – 24 Bulan</h4>
                            <p class="text-xs text-[#475569] leading-relaxed mb-4">
                                MPASI bernutrisi tinggi dan pemantauan tumbuh kembang bulanan secara intensif.
                            </p>
                            
                            <ul class="space-y-2 text-xs text-[#334155] border-t border-[#E2EBE5] pt-3.5">
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>MPASI padat protein hewani (telur, hati, ikan)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Timbang BB & ukur TB setiap bulan di Posyandu</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-[#16A34A] font-bold">✓</span>
                                    <span>Cuci tangan pakai sabun (CTPS) & sanitasi bersih</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Banner Semboyan Posyandu Kemenkes RI yang Menenangkan -->
            <div class="p-5 rounded-2xl bg-[#EDFBD3] border-2 border-[#163323]/25 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left select-none">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center text-xl font-bold flex-shrink-0 shadow-xs border border-[#163323]">
                        📣
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#166534] block">Semboyan Resmi Posyandu Kementerian Kesehatan RI</span>
                        <p class="text-sm font-black text-[#0F2418]">"Anak Sehat, Tambah Umur Tambah Berat, Tambah Pandai!"</p>
                    </div>
                </div>
                <a href="#kalkulator" class="px-5 py-2.5 rounded-xl bg-[#163323] text-white font-bold text-xs hover:bg-[#102419] transition shadow-xs flex-shrink-0">
                    Cek Status Anak Sekarang &rarr;
                </a>
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 9. AGENDA JADWAL POSYANDU TERDEKAT                                         -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-[#F8FAF8]" id="jadwal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block">Pelaksanaan Layanan</span>
                    <h3 class="text-3xl font-extrabold text-[#0F2418]">Agenda Jadwal Posyandu di Wilayah Anda</h3>
                    <p class="text-xs text-[#475569] mt-1">Jangan lewatkan jadwal penimbangan rutin dan imunisasi buah hati Anda bulan ini.</p>
                </div>
                @auth
                <a href="{{ route('jadwal.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#EDFBD3] transition shadow-xs self-start sm:self-auto">
                    <span>Lihat Seluruh Kalender Jadwal</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @endauth
            </div>

            @if(isset($jadwalTerdekat) && $jadwalTerdekat->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($jadwalTerdekat as $j)
                        <div class="bg-white p-6 rounded-3xl border-2 border-[#163323]/25 border-t-4 border-t-[#163323] hover:border-[#163323] shadow-md flex flex-col justify-between transition group">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/15">
                                        {{ $j->tanggal_pelaksanaan->translatedFormat('l, d F Y') }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#DCFCE7] text-[#15803D] border border-[#15803D]/30">
                                        Terjadwal
                                    </span>
                                </div>
                                
                                <h4 class="font-extrabold text-base text-[#0F2418] mb-1.5 group-hover:text-[#166534] transition">
                                    {{ $j->tema_kegiatan }}
                                </h4>
                                
                                <div class="space-y-1 text-xs text-[#475569] mb-4">
                                    <p class="flex items-center gap-1.5 font-semibold text-[#0F2418]">
                                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        {{ $j->posyandu?->nama_posyandu ?? 'Posyandu Terpadu' }}
                                    </p>
                                    <p class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $j->lokasi ?? $j->posyandu?->alamat ?? 'Balai RW Setempat' }}
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-[#E2EBE5] flex items-center justify-between text-xs text-[#475569]">
                                <span class="font-semibold text-[#0F2418]">
                                    Pukul {{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }} WIB
                                </span>
                                <span class="text-[11px] font-bold text-[#166534] flex items-center gap-1">
                                    Gratis & Umum
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Fallback card jika belum ada jadwal -->
                <div class="bg-white p-8 rounded-3xl border border-[#E2EBE5] shadow-xs text-center max-w-xl mx-auto space-y-4">
                    <div class="w-16 h-16 rounded-full bg-[#EDFBD3] text-[#0F2418] flex items-center justify-center mx-auto font-bold text-2xl">
                        📅
                    </div>
                    <h4 class="font-bold text-base text-[#0F2418]">Jadwal Rutin Posyandu Aktif Setiap Bulan</h4>
                    <p class="text-xs text-[#475569] leading-relaxed">
                        Posyandu di masing-masing RW buka rutin satu kali setiap bulan (minggu ke-1 s/d minggu ke-3). Hubungi kader Posyandu atau Ketua RT setempat untuk konfirmasi tanggal kegiatan.
                    </p>
                </div>
            @endif

            <!-- Daftar Unit Posyandu Terhubung -->
            @if(isset($daftarPosyandu) && $daftarPosyandu->isNotEmpty())
            <div class="mt-12 bg-white rounded-3xl p-6 border-2 border-[#163323]/25 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-[#0F2418]">Jejaring Posyandu yang Telah Terintegrasi:</h4>
                    <span class="text-xs text-[#166534] font-bold">{{ $totalPosyandu ?? 15 }} Posyandu Terdaftar</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($daftarPosyandu as $p)
                        <span class="px-3 py-1.5 rounded-xl bg-[#F8FAF8] border border-[#163323]/20 text-xs font-semibold text-[#0F2418] flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#BAF817]"></span>
                            {{ $p->nama_posyandu }} <span class="text-[10px] text-[#475569]">({{ $p->kelurahan_desa ?? 'Wilayah' }})</span>
                        </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 10. FAQ: PERTANYAAN YANG SERING DIAJUKAN ORANG TUA                         -->
    <!-- ========================================================================= -->
    <section class="py-20 bg-white border-t border-[#E2EBE5]" id="faq">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block mb-2">Pusat Bantuan & Edukasi</span>
                <h2 class="text-3xl font-extrabold text-[#0F2418]">Pertanyaan Umum Seputar Lentera Cilik & Posyandu</h2>
                <p class="text-xs sm:text-sm text-[#475569] mt-2">
                    Temukan jawaban cepat seputar penggunaan aplikasi KMS daring, pendaftaran akun orang tua, dan layanan penimbangan.
                </p>
            </div>

            <div class="space-y-4">
                <!-- Q1 -->
                <details class="group bg-[#F8FAF8] rounded-2xl border-2 border-[#163323]/25 hover:border-[#163323] p-5 transition [&_summary::-webkit-details-marker]:hidden shadow-xs">
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-[#0F2418]">
                        <span>Apakah akun untuk orang tua dipungut biaya?</span>
                        <span class="transition group-open:rotate-180 text-[#166534]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs text-[#334155] leading-relaxed">
                        Tidak. Layanan Lentera Cilik untuk orang tua 100% <strong>GRATIS</strong>. Setiap orang tua dapat mendaftar mandiri, menautkan data buah hati, dan melihat grafik pertumbuhan KMS daring tanpa biaya langganan.
                    </p>
                </details>

                <!-- Q2 -->
                <details class="group bg-[#F8FAF8] rounded-2xl border-2 border-[#163323]/25 hover:border-[#163323] p-5 transition [&_summary::-webkit-details-marker]:hidden shadow-xs">
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-[#0F2418]">
                        <span>Apakah buku KMS digital ini menggantikan buku KIA fisik?</span>
                        <span class="transition group-open:rotate-180 text-[#166534]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs text-[#334155] leading-relaxed">
                        Lentera Cilik berfungsi sebagai <strong>pelengkap digital yang praktis</strong>. Buku KIA fisik tetap disimpan di rumah dan dibawa saat ke Posyandu atau imunisasi. Keunggulan versi digital adalah orang tua dapat mengecek grafik pertumbuhan dan riwayat vaksin kapan saja melalui HP tanpa takut buku fisik hilang atau rusak.
                    </p>
                </details>

                <!-- Q3 -->
                <details class="group bg-[#F8FAF8] rounded-2xl border-2 border-[#163323]/25 hover:border-[#163323] p-5 transition [&_summary::-webkit-details-marker]:hidden shadow-xs">
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-[#0F2418]">
                        <span>Bagaimana cara mendaftarkan anak saya ke sistem?</span>
                        <span class="transition group-open:rotate-180 text-[#166534]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs text-[#334155] leading-relaxed">
                        Ada dua cara mudah: (1) Kader Posyandu akan mendaftarkan data balita Anda saat hari penimbangan di Meja 1, atau (2) Anda dapat mendaftar akun orang tua secara online melalui tombol <em>"Daftar Akun Orang Tua"</em> dan mengisi formulir data anak secara mandiri.
                    </p>
                </details>

                <!-- Q4 -->
                <details class="group bg-[#F8FAF8] rounded-2xl border-2 border-[#163323]/25 hover:border-[#163323] p-5 transition [&_summary::-webkit-details-marker]:hidden shadow-xs">
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-[#0F2418]">
                        <span>Apa yang harus saya lakukan jika grafik anak saya berada di Bawah Garis Merah (BGM)?</span>
                        <span class="transition group-open:rotate-180 text-[#166534]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs text-[#334155] leading-relaxed">
                        Jangan panik. BGM adalah tanda peringatan untuk segera berkonsultasi dengan Bidan Desa atau Dokter di Puskesmas. Kader di Posyandu akan memberikan surat rujukan agar anak mendapatkan intervensi gizi tambahan (seperti Formula F-75 / F-100 atau PMT pemulihan) dan pemeriksaan laboratorium bila diperlukan.
                    </p>
                </details>

                <!-- Q5 -->
                <details class="group bg-[#F8FAF8] rounded-2xl border-2 border-[#163323]/25 hover:border-[#163323] p-5 transition [&_summary::-webkit-details-marker]:hidden shadow-xs">
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-[#0F2418]">
                        <span>Apakah data anak saya aman dan terjaga kerahasiaannya?</span>
                        <span class="transition group-open:rotate-180 text-[#166534]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs text-[#334155] leading-relaxed">
                        Sangat aman. Setiap akun orang tua hanya dapat melihat rekam medis dan data antropometri buah hatinya sendiri. Akses antar peran dibatasi ketat oleh sistem keamanan berbasis role (Orang Tua, Kader, dan Petugas Kesehatan).
                    </p>
                </details>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 11. CALL TO ACTION BANNER                                                 -->
    <!-- ========================================================================= -->
    <section class="py-16 bg-[#163323] text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#BAF817] text-[#163323] font-bold text-xs">
                Ayo ke Posyandu Setiap Bulan
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Mari Bersama Wujudkan Generasi Emas Bebas Stunting
            </h2>
            <p class="text-xs sm:text-sm text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Tumbuh kembang anak hanya terjadi satu kali seumur hidup. Awasi setiap sentimeter dan kilogramnya dengan penuh kasih bersama Lentera Cilik.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" 
                       class="px-8 py-4 rounded-2xl bg-[#BAF817] text-[#163323] font-extrabold text-sm hover:bg-[#A6E210] transition shadow-lg">
                        Buka Dashboard Si Kecil
                    </a>
                @else
                    <a href="{{ route('register') }}" 
                       class="px-8 py-4 rounded-2xl bg-[#BAF817] text-[#163323] font-extrabold text-sm hover:bg-[#A6E210] transition shadow-lg">
                        Daftar Akun Orang Tua Sekarang (Gratis)
                    </a>
                    <a href="{{ route('login') }}" 
                       class="px-8 py-4 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm transition border border-white/20">
                        Masuk Petugas & Kader
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 12. FOOTER LENGKAP                                                        -->
    <!-- ========================================================================= -->
    <footer class="mt-auto bg-[#0C1A12] text-white pt-14 pb-10 border-t-2 border-[#163323]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-10 pb-10 border-b border-white/10">
                
                <!-- Kolom 1: Brand & Deskripsi -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-[#163323] border-2 border-white/20 text-[#BAF817] flex items-center justify-center font-bold shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="font-extrabold text-xl tracking-tight text-white block leading-none">Lentera Cilik</span>
                            <span class="text-xs text-[#BAF817] font-semibold tracking-wide">Posyandu & Tumbuh Kembang</span>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-300 leading-relaxed max-w-sm">
                        Platform digital Posyandu untuk pemantauan tumbuh kembang balita, deteksi dini stunting, dan imunisasi terpadu standar Kementerian Kesehatan RI.
                    </p>

                    <!-- Mini Pill Badges Kredibilitas -->
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#163323] border border-[#BAF817]/40 text-[#BAF817] text-[11px] font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#BAF817]"></span>
                            <span>Permenkes No. 2 / 2020</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#163323] border border-white/15 text-gray-200 text-[11px] font-medium">
                            <svg class="w-3 h-3 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Standar Baku WHO</span>
                        </span>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div class="md:col-span-3 space-y-3.5">
                    <h5 class="text-xs font-extrabold uppercase tracking-wider text-[#BAF817] flex items-center gap-2">
                        <span class="w-1.5 h-3 bg-[#BAF817] rounded-full"></span>
                        <span>Menu Cepat</span>
                    </h5>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="#kms-daring" class="text-gray-300 hover:text-[#BAF817] hover:translate-x-1 inline-flex items-center gap-1.5 transition-all duration-150">
                                <span class="text-[#BAF817] text-[10px]">›</span>
                                <span>Kartu KMS Digital</span>
                            </a>
                        </li>
                        <li>
                            <a href="#kalkulator" class="text-gray-300 hover:text-[#BAF817] hover:translate-x-1 inline-flex items-center gap-1.5 transition-all duration-150">
                                <span class="text-[#BAF817] text-[10px]">›</span>
                                <span>Kalkulator Gizi WHO</span>
                            </a>
                        </li>
                        <li>
                            <a href="#alur-5-meja" class="text-gray-300 hover:text-[#BAF817] hover:translate-x-1 inline-flex items-center gap-1.5 transition-all duration-150">
                                <span class="text-[#BAF817] text-[10px]">›</span>
                                <span>Alur 5 Meja Posyandu</span>
                            </a>
                        </li>
                        <li>
                            <a href="#imunisasi" class="text-gray-300 hover:text-[#BAF817] hover:translate-x-1 inline-flex items-center gap-1.5 transition-all duration-150">
                                <span class="text-[#BAF817] text-[10px]">›</span>
                                <span>Jadwal Imunisasi Rutin</span>
                            </a>
                        </li>
                        <li>
                            <a href="#faq" class="text-gray-300 hover:text-[#BAF817] hover:translate-x-1 inline-flex items-center gap-1.5 transition-all duration-150">
                                <span class="text-[#BAF817] text-[10px]">›</span>
                                <span>Tanya Jawab (FAQ)</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak & Hotline Posyandu -->
                <div class="md:col-span-4 space-y-3.5">
                    <h5 class="text-xs font-extrabold uppercase tracking-wider text-[#BAF817] flex items-center gap-2">
                        <span class="w-1.5 h-3 bg-[#BAF817] rounded-full"></span>
                        <span>Pusat Layanan Posyandu</span>
                    </h5>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        Perlu informasi jadwal timbang atau konsultasi rujukan balita? Kader Posyandu siap mendampingi keluarga Anda.
                    </p>

                    <!-- Kartu Kontak Bergaris Lines Halus -->
                    <div class="p-4 rounded-2xl bg-[#163323]/80 border-2 border-[#163323] hover:border-white/30 transition shadow-xs space-y-2.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-[#BAF817] text-[#163323] flex items-center justify-center flex-shrink-0 font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <span class="text-[10px] text-gray-300 uppercase tracking-wider block font-medium">Hotline Posyandu / KIA</span>
                                <a href="tel:081234567890" class="text-sm font-extrabold text-[#BAF817] hover:underline font-mono">0812-3456-7890</a>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-white/10 flex items-center justify-between text-[11px] text-gray-300">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Senin – Jumat, 08.00 – 15.00 WIB</span>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-400">
                <p>&copy; {{ date('Y') }} <strong class="text-white font-bold">Lentera Cilik</strong>. Menjaga Tumbuh Kembang Buah Hati dengan Penuh Kasih.</p>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#163323] border border-[#BAF817]/30 text-[11px] font-semibold text-[#BAF817]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#BAF817]"></span>
                        <span>Standar Antropometri Kemenkes RI</span>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- ========================================================================= -->
    <!-- 13. JAVASCRIPT: KMS PREVIEW SWITCHER & INTERACTIVE ANTHROPOMETRY ENGINE   -->
    <!-- ========================================================================= -->
    <script>
        // Data Mockup Balita Contoh (Laki-laki & Perempuan)
        const sampleBalita = {
            boy: {
                initial: "B",
                nama: "Muhammad Bilal Al-Fatih",
                jkLabel: "Laki-laki",
                jkCode: "L",
                sub: "Usia: 18 Bulan • Posyandu Melati 01",
                statusGizi: "Gizi Baik",
                statusGiziClass: "bg-[#DCFCE7] text-[#15803D]",
                bb: "11.20 kg",
                tb: "83.5 cm",
                statusTb: "Normal",
                statusTbClass: "text-[#15803D]",
                lila: "15.0 / 47.2 cm",
                themeBg: "#F0F9FF",
                themeBorder: "#BAE6FD",
                avatarBg: "#0284C7",
                textTone: "#0C4A6E",
                badgeJkBg: "bg-[#BAE6FD] text-[#0369A1]",
                curveColor: "#0284C7",
                curvePath: "M 20,92 L 100,75 L 180,60 L 260,48 L 340,36",
                dots: [
                    { cx: 20, cy: 92 },
                    { cx: 100, cy: 75 },
                    { cx: 180, cy: 60 },
                    { cx: 260, cy: 48 },
                    { cx: 340, cy: 36 }
                ],
                nextVaccine: "DPT-HB-Hib Lanjutan",
                suplemen: "Vitamin A Merah + Cacing"
            },
            girl: {
                initial: "C",
                nama: "Cantik Kartika",
                jkLabel: "Perempuan",
                jkCode: "P",
                sub: "Usia: 9 Bulan • Posyandu Flamboyan 01",
                statusGizi: "Gizi Baik",
                statusGiziClass: "bg-[#DCFCE7] text-[#15803D]",
                bb: "8.90 kg",
                tb: "71.5 cm",
                statusTb: "Normal",
                statusTbClass: "text-[#15803D]",
                lila: "14.5 / 44.0 cm",
                themeBg: "#FDF2F8",
                themeBorder: "#FBCFE8",
                avatarBg: "#DB2777",
                textTone: "#831843",
                badgeJkBg: "bg-[#FCE7F3] text-[#BE185D]",
                curveColor: "#DB2777",
                curvePath: "M 20,95 L 100,78 L 180,64 L 260,52 L 340,42",
                dots: [
                    { cx: 20, cy: 95 },
                    { cx: 100, cy: 78 },
                    { cx: 180, cy: 64 },
                    { cx: 260, cy: 52 },
                    { cx: 340, cy: 42 }
                ],
                nextVaccine: "Campak-Rubella (MR 1)",
                suplemen: "Vitamin A Biru + Obat Cacing"
            }
        };

        function switchKmsPreview(gender) {
            const data = sampleBalita[gender];
            if (!data) return;

            // Tab styling
            const tabBoy = document.getElementById('tabBoy');
            const tabGirl = document.getElementById('tabGirl');

            if (gender === 'boy') {
                tabBoy.className = "flex-1 py-1.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-[#163323] text-white shadow-xs";
                tabGirl.className = "flex-1 py-1.5 px-3 rounded-xl text-xs font-semibold text-[#475569] hover:text-[#0F2418] transition flex items-center justify-center gap-1.5";
            } else {
                tabGirl.className = "flex-1 py-1.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-[#163323] text-white shadow-xs";
                tabBoy.className = "flex-1 py-1.5 px-3 rounded-xl text-xs font-semibold text-[#475569] hover:text-[#0F2418] transition flex items-center justify-center gap-1.5";
            }

            // Update Header Profile
            const headerBox = document.getElementById('kmsHeaderBox');
            headerBox.style.backgroundColor = data.themeBg;
            headerBox.style.borderColor = data.themeBorder;

            const avatar = document.getElementById('kmsAvatar');
            avatar.textContent = data.initial;
            avatar.style.backgroundColor = data.avatarBg;

            const nama = document.getElementById('kmsNama');
            nama.textContent = data.nama;
            nama.style.color = data.textTone;

            const badgeJk = document.getElementById('kmsBadgeJk');
            badgeJk.textContent = data.jkLabel;
            badgeJk.className = "text-[10px] px-2 py-0.5 rounded-full font-bold " + data.badgeJkBg;

            document.getElementById('kmsSub').textContent = data.sub;

            // Update Metrics
            document.getElementById('kmsBb').textContent = data.bb;
            document.getElementById('kmsTb').textContent = data.tb;
            document.getElementById('kmsLila').textContent = data.lila;

            const statusTb = document.getElementById('kmsStatusTb');
            statusTb.textContent = data.statusTb;
            statusTb.className = "text-[11px] font-extrabold " + data.statusTbClass;

            // Update Curve Path and Dots
            const path = document.getElementById('svgCurvePath');
            path.setAttribute('d', data.curvePath);
            path.setAttribute('stroke', data.curveColor);

            data.dots.forEach((d, idx) => {
                const dot = document.getElementById('dot' + idx);
                if (dot) {
                    dot.setAttribute('cx', d.cx);
                    dot.setAttribute('cy', d.cy);
                    if (idx < 4) {
                        dot.setAttribute('fill', data.curveColor);
                    }
                }
            });

            // Update Next Vaccine & Supplement
            document.getElementById('kmsNextVaccine').textContent = data.nextVaccine;
            document.getElementById('kmsSuplemen').textContent = data.suplemen;
        }

        // ==========================================
        // WHO 2006 / PERMENKES No. 2/2020 ENGINE
        // ==========================================
        function getMedianBbU(jk, bulan) {
            if (jk === 'L') {
                if (bulan <= 0) return 3.3;
                if (bulan <= 6) return 3.3 + (bulan * 0.77);
                if (bulan <= 12) return 7.9 + ((bulan - 6) * 0.28);
                if (bulan <= 24) return 9.6 + ((bulan - 12) * 0.22);
                if (bulan <= 60) return 12.2 + ((bulan - 24) * 0.17);
                return 18.3;
            } else {
                if (bulan <= 0) return 3.2;
                if (bulan <= 6) return 3.2 + (bulan * 0.68);
                if (bulan <= 12) return 7.3 + ((bulan - 6) * 0.27);
                if (bulan <= 24) return 8.9 + ((bulan - 12) * 0.22);
                if (bulan <= 60) return 11.5 + ((bulan - 24) * 0.18);
                return 18.0;
            }
        }

        function getSdBbU(jk, bulan) {
            if (jk === 'L') {
                if (bulan <= 12) return 0.95;
                if (bulan <= 24) return 1.15;
                return 1.65;
            } else {
                if (bulan <= 12) return 0.90;
                if (bulan <= 24) return 1.10;
                return 1.60;
            }
        }

        function getMedianTbU(jk, bulan) {
            if (jk === 'L') {
                if (bulan <= 0) return 49.9;
                if (bulan <= 6) return 49.9 + (bulan * 2.95);
                if (bulan <= 12) return 67.6 + ((bulan - 6) * 1.35);
                if (bulan <= 24) return 75.7 + ((bulan - 12) * 0.95);
                if (bulan <= 60) return 87.1 + ((bulan - 24) * 0.64);
                return 110.0;
            } else {
                if (bulan <= 0) return 49.1;
                if (bulan <= 6) return 49.1 + (bulan * 2.77);
                if (bulan <= 12) return 65.7 + ((bulan - 6) * 1.38);
                if (bulan <= 24) return 74.0 + ((bulan - 12) * 0.98);
                if (bulan <= 60) return 85.7 + ((bulan - 24) * 0.68);
                return 109.4;
            }
        }

        function getSdTbU(jk, bulan) {
            if (bulan <= 12) return 2.3;
            if (bulan <= 24) return 2.9;
            return 3.8;
        }

        function hitungStatusMandiri() {
            const jk = document.querySelector('input[name="calcJk"]:checked').value;
            const usia = parseInt(document.getElementById('calcUsia').value) || 0;
            const bb = parseFloat(document.getElementById('calcBb').value) || 0;
            let tb = parseFloat(document.getElementById('calcTb').value) || 0;
            const caraUkur = document.getElementById('calcCaraUkur').value;

            // Koreksi tinggi/panjang badan
            let tbDisesuaikan = tb;
            if (usia < 24 && caraUkur === 'berdiri') {
                tbDisesuaikan += 0.7;
            } else if (usia >= 24 && caraUkur === 'terlentang') {
                tbDisesuaikan -= 0.7;
            }

            // Hitung Z-Score BB/U
            const medianBb = getMedianBbU(jk, usia);
            const sdBb = getSdBbU(jk, usia);
            const zBbU = ((bb - medianBb) / sdBb);

            // Hitung Z-Score TB/U
            const medianTb = getMedianTbU(jk, usia);
            const sdTb = getSdTbU(jk, usia);
            const zTbU = ((tbDisesuaikan - medianTb) / sdTb);

            // Klasifikasi BB/U
            let labelBbU = "Normal";
            let classBbU = "bg-[#DCFCE7] text-[#15803D]";
            if (zBbU < -3.0) {
                labelBbU = "Berat Sangat Kurang";
                classBbU = "bg-[#FEE2E2] text-[#DC2626]";
            } else if (zBbU < -2.0) {
                labelBbU = "Berat Kurang";
                classBbU = "bg-[#FEF08A] text-[#854D0E]";
            } else if (zBbU > 1.0) {
                labelBbU = "Risiko Berat Lebih";
                classBbU = "bg-[#FEF08A] text-[#854D0E]";
            }

            // Klasifikasi TB/U (Stunting)
            let labelTbU = "Normal (Bebas Stunting)";
            let classTbU = "bg-[#DCFCE7] text-[#15803D]";
            if (zTbU < -3.0) {
                labelTbU = "Sangat Pendek (Severely Stunted)";
                classTbU = "bg-[#FEE2E2] text-[#DC2626]";
            } else if (zTbU < -2.0) {
                labelTbU = "Pendek (Stunted)";
                classTbU = "bg-[#FEF08A] text-[#854D0E]";
            } else if (zTbU > 3.0) {
                labelTbU = "Tinggi";
                classTbU = "bg-[#DCFCE7] text-[#15803D]";
            }

            // Klasifikasi BB/TB aproksimasi
            let labelBbTb = "Gizi Baik (Normal)";
            let classBbTb = "bg-[#DCFCE7] text-[#15803D]";
            let zBbTb = zBbU - (zTbU * 0.4);
            if (zBbTb < -3.0) {
                labelBbTb = "Gizi Buruk";
                classBbTb = "bg-[#FEE2E2] text-[#DC2626]";
            } else if (zBbTb < -2.0) {
                labelBbTb = "Gizi Kurang";
                classBbTb = "bg-[#FEF08A] text-[#854D0E]";
            } else if (zBbTb > 2.0) {
                labelBbTb = "Gizi Lebih / Obesitas";
                classBbTb = "bg-[#FEF08A] text-[#854D0E]";
            }

            // Tampilkan ke UI
            document.getElementById('resBbU').textContent = labelBbU;
            document.getElementById('resBbU').className = "px-2.5 py-1 rounded-xl text-xs font-bold inline-block " + classBbU;
            document.getElementById('resZBbU').textContent = "Z-Score: " + (zBbU >= 0 ? "+" : "") + zBbU.toFixed(2) + " SD";

            document.getElementById('resTbU').textContent = labelTbU;
            document.getElementById('resTbU').className = "px-2.5 py-1 rounded-xl text-xs font-bold inline-block " + classTbU;
            document.getElementById('resZTbU').textContent = "Z-Score: " + (zTbU >= 0 ? "+" : "") + zTbU.toFixed(2) + " SD";

            document.getElementById('resBbTb').textContent = labelBbTb;
            document.getElementById('resBbTb').className = "px-2.5 py-1 rounded-xl text-xs font-bold inline-block " + classBbTb;
            document.getElementById('resZBbTb').textContent = "Z-Score: " + (zBbTb >= 0 ? "+" : "") + zBbTb.toFixed(2) + " SD";

            // Overall Summary Badge & Saran
            const overall = document.getElementById('calcOverallBadge');
            const saran = document.getElementById('resSaran');

            if (zTbU < -2.0 || zBbU < -2.0 || zBbTb < -2.0) {
                overall.textContent = "Butuh Pantauan & Rujukan";
                overall.className = "px-3 py-1 rounded-full text-xs font-bold bg-[#FEE2E2] text-[#DC2626]";
                saran.textContent = "Ditemukan indikasi berat atau tinggi badan di bawah batas normal (-2 SD). Segera bawa si kecil ke Posyandu atau Puskesmas terdekat untuk konsultasi dengan tenaga gizi/dokter, evaluasi asupan MPASI protein hewani, dan pemeriksaan kesehatan menyeluruh.";
            } else {
                overall.textContent = "Pertumbuhan Optimal";
                overall.className = "px-3 py-1 rounded-full text-xs font-bold bg-[#DCFCE7] text-[#15803D]";
                saran.textContent = "Pertumbuhan si kecil berada dalam jalur kurva hijau ideal standar WHO. Lanjutkan pemberian makanan bergizi dengan gizi seimbang, cukupi protein hewani (telur, ikan, daging), serta bawa selalu si kecil ke Posyandu setiap bulan.";
            }
        }
    </script>
</body>
</html>
