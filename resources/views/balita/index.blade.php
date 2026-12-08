{{-- Tampilan Daftar Data Balita | Data dikirim dari BalitaController::index() | Query tabel: balita, posyandu, orang_tua, pemeriksaan --}}
@extends('layouts.app')

@section('title', auth()->user()->isOrangTua() ? 'Profil Buah Hati' : 'Data Balita')
@section('header_title', auth()->user()->isOrangTua() ? 'Buku & Profil Buah Hati Tercinta' : 'Daftar Balita Posyandu')
@section('header_subtitle', auth()->user()->isOrangTua() ? 'Pantau kartu identitas resmi, riwayat tumbuh kembang, dan jadwal posyandu si kecil.' : 'Pantau identitas, posyandu binaan, dan riwayat pertumbuhan balita.')

@section('topbar_actions')
@if(auth()->user()->isKader())
<a href="{{ route('balita.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    <span>+ Tambah Balita Baru</span>
</a>
@elseif(auth()->user()->isOrangTua())
<a href="{{ route('register.balita') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    <span>+ Daftarkan Balita Anda</span>
</a>
@endif
@endsection

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#64748B] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418]">{{ auth()->user()->isOrangTua() ? 'Profil Buah Hati' : 'Data Balita' }}</span>
    </nav>

    @if(auth()->user()->isOrangTua())
        {{-- ====================================================================== --}}
        {{-- KHUSUS RUANG ORANG TUA: KARTU PROFIL & SHOWCASE TUMBUH KEMBANG BUAH HATI --}}
        {{-- ====================================================================== --}}
        <div class="space-y-6">
            @forelse($balitas as $b)
                @php
                    $sudahBulanIni = $b->pemeriksaanTerakhir && $b->pemeriksaanTerakhir->tanggal_pemeriksaan >= now()->startOfMonth();
                    $vaksinSelesai = $b->riwayatImunisasi->where('status', 'diberikan')->count();
                    $persenVaksin = min(100, round(($vaksinSelesai / 12) * 100));
                @endphp
                <div class="bg-white rounded-3xl border-2 border-[#163323]/15 shadow-sm overflow-hidden transition hover:border-[#163323]/30">
                    
                    <!-- Header Kartu Buah Hati -->
                    <div class="p-5 sm:p-6 bg-gradient-to-r from-[#F8FAF8] via-[#F4F9F4] to-white border-b border-[#E2E8F0]">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                            <div class="flex items-start sm:items-center gap-4">
                                @if($b->foto_url)
                                    <img src="{{ $b->foto_url }}" alt="{{ $b->nama_lengkap }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-[#163323]/20 shadow-md flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl {{ $b->jenis_kelamin === 'L' ? 'bg-[#EDFBD3] text-[#0F2418]' : 'bg-[#FFF1F2] text-[#BE123C]' }} flex items-center justify-center font-black text-2xl shadow-inner border border-[#163323]/15 flex-shrink-0">
                                        {{ strtoupper(substr($b->nama_lengkap, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-lg sm:text-2xl font-black text-[#0F2418] tracking-tight truncate">{{ $b->nama_lengkap }}</h2>
                                        @if($b->nama_panggilan)
                                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-[#CBD5E1] text-[#334155] text-xs font-semibold">
                                                Panggilan: {{ $b->nama_panggilan }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        @if($b->jenis_kelamin === 'L')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#EDFBD3] border border-[#163323]/20 text-[#163323] text-xs font-bold">
                                                <span class="w-2 h-2 rounded-full bg-[#166534]"></span>
                                                <span>Laki-laki</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#FDF2F4] border border-[#FECDD3] text-[#9F1239] text-xs font-bold">
                                                <span class="w-2 h-2 rounded-full bg-[#E11D48]"></span>
                                                <span>Perempuan</span>
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#334155] text-xs font-bold">
                                            🎂 Usia: {{ $b->usia_formatted }}
                                        </span>

                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#334155] text-xs font-bold">
                                            <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            <span>{{ $b->posyandu?->nama_posyandu ?? 'Posyandu Binaan' }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi Cepat Buah Hati -->
                            <div class="flex items-center gap-2.5 self-start md:self-auto flex-wrap">
                                <a href="{{ route('balita.show', $b) }}" 
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                                    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                    <span>Buka Buku KMS & Grafik</span>
                                </a>
                                <a href="{{ route('imunisasi.index') }}" 
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border-2 border-[#163323]/20 text-[#163323] text-xs font-bold hover:bg-[#EDFBD3] transition shadow-2xs">
                                    <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>Buku Imunisasi</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 sm:p-6 space-y-6">
                        
                        <!-- Pengingat Ramah Penimbangan Rutin Bulan Ini -->
                        @if($sudahBulanIni)
                            <div class="p-4 sm:p-5 rounded-2xl bg-[#EDFBD3]/60 border-2 border-[#163323]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start sm:items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-[#163323] text-[#BAF817] flex items-center justify-center flex-shrink-0 shadow-xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="font-bold text-[#0F2418] text-sm">Penimbangan Bulan Ini Sudah Dilakukan! 🌟</h4>
                                            <span class="px-2.5 py-0.5 rounded-full bg-[#163323] text-[#BAF817] text-[10px] font-black">Sesi {{ $b->pemeriksaanTerakhir->tanggal_pemeriksaan->translatedFormat('d F Y') }}</span>
                                        </div>
                                        <p class="text-xs text-[#334155] mt-0.5">
                                            Hasil pengukuran: BB <strong class="text-[#0F2418]">{{ number_format($b->pemeriksaanTerakhir->berat_badan, 2) }} kg</strong>, PB/TB <strong class="text-[#0F2418]">{{ number_format($b->pemeriksaanTerakhir->tinggi_badan, 1) }} cm</strong>. Status Gizi: <strong class="text-[#166534]">{{ $b->pemeriksaanTerakhir->status_bb_tb_ringkas }}</strong>.
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('balita.show', $b) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition whitespace-nowrap self-start sm:self-auto shadow-xs">
                                    <span>Lihat Catatan Lengkap</span>
                                    <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        @else
                            <div class="p-4 sm:p-5 rounded-2xl bg-[#F4F9F1] border-2 border-[#163323]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start sm:items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center flex-shrink-0 border border-[#163323]/15 shadow-2xs">
                                        <svg class="w-5 h-5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="font-bold text-[#0F2418] text-sm">Pengingat Penimbangan Bulan {{ now()->translatedFormat('F Y') }}</h4>
                                            <span class="px-2.5 py-0.5 rounded-full bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/15 text-[10px] font-black">Rutin Bulanan</span>
                                        </div>
                                        <p class="text-xs text-[#334155] mt-0.5">
                                            Ananda belum melakukan penimbangan bulan ini di <strong class="text-[#0F2418]">{{ $b->posyandu?->nama_posyandu ?? 'posyandu binaan' }}</strong>. Mari hadir ke Posyandu agar kurva pertumbuhan dan status gizi buah hati terus terpantau dengan baik. 🌿
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('jadwal.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition whitespace-nowrap self-start sm:self-auto shadow-xs">
                                    <span>Cek Jadwal Posyandu</span>
                                    <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        @endif

                        <!-- Identitas Resmi & Data Kelahiran (Buku KIA) -->
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#475569] mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Identitas Resmi & Riwayat Kelahiran (Buku KIA)</span>
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                                <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">NIK Ananda</span>
                                    <span class="block text-xs font-mono font-bold text-[#0F2418] mt-0.5 truncate">{{ $b->nik ?? 'Belum ada NIK' }}</span>
                                </div>

                                <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">No. Kartu Keluarga</span>
                                    <span class="block text-xs font-mono font-bold text-[#0F2418] mt-0.5 truncate">{{ $b->no_kartu_keluarga ?? '-' }}</span>
                                </div>

                                <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">Kelahiran</span>
                                    <span class="block text-xs font-bold text-[#0F2418] mt-0.5 truncate">
                                        {{ $b->tempat_lahir ?? '-' }}, {{ $b->tanggal_lahir ? $b->tanggal_lahir->format('d/m/Y') : '-' }}
                                    </span>
                                </div>

                                <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">Anak Ke / Gol. Darah</span>
                                    <span class="block text-xs font-bold text-[#0F2418] mt-0.5">
                                        Ke-{{ $b->anak_ke ?? 1 }} &bull; {{ $b->golongan_darah ?? 'Gol. -' }}
                                    </span>
                                </div>

                                <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">BB & PB Lahir</span>
                                    <span class="block text-xs font-bold text-[#0F2418] mt-0.5">
                                        {{ $b->berat_badan_lahir ? number_format($b->berat_badan_lahir, 2) . ' kg' : '-' }} &bull; {{ $b->panjang_badan_lahir ? number_format($b->panjang_badan_lahir, 1) . ' cm' : '-' }}
                                    </span>
                                </div>

                                <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">Status Buku KIA</span>
                                    <span class="block text-xs font-bold {{ $b->memiliki_buku_kia ? 'text-[#166534]' : 'text-[#64748B]' }} mt-0.5">
                                        {{ $b->memiliki_buku_kia ? '✓ Memiliki Buku Fisik' : 'Belum Memiliki' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- 2 Kolom: Ringkasan Pengukuran Terakhir & Status Imunisasi -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            <!-- Kolom 1: Status Antropometri & Gizi Terakhir -->
                            <div class="p-4 sm:p-5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/80 space-y-3">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-black text-[#0F2418] uppercase tracking-wide flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                        <span>Status Tumbuh Kembang Terakhir</span>
                                    </h4>
                                    @if($b->pemeriksaanTerakhir)
                                        <span class="text-[11px] text-[#64748B]">Sesi {{ $b->pemeriksaanTerakhir->tanggal_pemeriksaan->translatedFormat('d M Y') }}</span>
                                    @endif
                                </div>

                                @if($b->pemeriksaanTerakhir)
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1">
                                        <div class="p-2.5 rounded-xl bg-white border border-[#E2E8F0] text-center">
                                            <span class="block text-[10px] text-[#64748B] font-bold">Berat Badan</span>
                                            <span class="block text-sm font-black text-[#0F2418]">{{ number_format($b->pemeriksaanTerakhir->berat_badan, 2) }} <span class="text-[10px] font-normal">kg</span></span>
                                        </div>
                                        <div class="p-2.5 rounded-xl bg-white border border-[#E2E8F0] text-center">
                                            <span class="block text-[10px] text-[#64748B] font-bold">Panjang/Tinggi</span>
                                            <span class="block text-sm font-black text-[#0F2418]">{{ number_format($b->pemeriksaanTerakhir->tinggi_badan, 1) }} <span class="text-[10px] font-normal">cm</span></span>
                                        </div>
                                        <div class="p-2.5 rounded-xl bg-white border border-[#E2E8F0] text-center">
                                            <span class="block text-[10px] text-[#64748B] font-bold">Status Gizi</span>
                                            <span class="block text-[11px] font-bold {{ $b->pemeriksaanTerakhir->status_bb_tb === 'gizi_baik' ? 'text-[#166534]' : 'text-amber-700' }} truncate">
                                                {{ $b->pemeriksaanTerakhir->status_bb_tb_ringkas }}
                                            </span>
                                        </div>
                                        <div class="p-2.5 rounded-xl bg-white border border-[#E2E8F0] text-center">
                                            <span class="block text-[10px] text-[#64748B] font-bold">Deteksi Stunting</span>
                                            <span class="block text-[11px] font-bold {{ in_array($b->pemeriksaanTerakhir->status_tb_u, ['pendek', 'sangat_pendek']) ? 'text-[#DC2626]' : 'text-[#166534]' }} truncate">
                                                {{ $b->pemeriksaanTerakhir->status_tb_u_ringkas }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="pt-1">
                                        <a href="{{ route('balita.show', $b) }}" class="text-xs font-bold text-[#166534] hover:underline inline-flex items-center gap-1">
                                            <span>Buka grafik kurva pertumbuhan KMS lengkap</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </a>
                                    </div>
                                @else
                                    <div class="py-4 text-center text-[#64748B] text-xs">
                                        <p>Belum ada catatan penimbangan di posyandu.</p>
                                        <p class="text-[11px] text-[#94A3B8] mt-0.5">Bawa buah hati ke posyandu pada jadwal terdekat untuk pemeriksaan pertama.</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Kolom 2: Capaian Imunisasi Nasional -->
                            <div class="p-4 sm:p-5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/80 space-y-3">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-black text-[#0F2418] uppercase tracking-wide flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span>Capaian Imunisasi Dasar Nasional</span>
                                    </h4>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#EDFBD3] text-[#163323] border border-[#163323]/15 text-[10px] font-black">
                                        {{ $vaksinSelesai }} / 12 Vaksin
                                    </span>
                                </div>

                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs font-bold text-[#334155]">
                                        <span>Progres Kelengkapan Vaksin</span>
                                        <span>{{ $persenVaksin }}%</span>
                                    </div>
                                    <div class="w-full bg-[#E2E8F0] h-2.5 rounded-full overflow-hidden">
                                        <div class="bg-[#163323] h-2.5 rounded-full transition-all duration-500" style="width: {{ $persenVaksin }}%"></div>
                                    </div>
                                    <p class="text-[11px] text-[#64748B] pt-0.5">
                                        Perlindungan optimal terhadap hepatitis B, TBC, polio, difteri, pertusis, campak, rubella, dan meningitis.
                                    </p>
                                </div>

                                <div class="pt-1">
                                    <a href="{{ route('imunisasi.index') }}" class="text-xs font-bold text-[#166534] hover:underline inline-flex items-center gap-1">
                                        <span>Lihat riwayat & jadwal rekomendasi 12 imunisasi</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            @empty
                <!-- Empty State jika orang tua belum mendaftarkan balita -->
                <div class="bg-white rounded-3xl border-2 border-dashed border-[#163323]/20 p-8 sm:p-12 text-center shadow-xs">
                    <div class="w-16 h-16 rounded-2xl bg-[#EDFBD3] text-[#0F2418] flex items-center justify-center mx-auto mb-4 border border-[#163323]/15">
                        <svg class="w-8 h-8 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <h3 class="text-lg font-black text-[#0F2418]">Belum Ada Data Buah Hati Terdaftar</h3>
                    <p class="text-xs text-[#64748B] max-w-md mx-auto mt-1 mb-6">
                        Daftarkan buah hati Anda untuk mulai memantau catatan Buku KIA, grafik kurva KMS digital, serta riwayat imunisasi nasional di posyandu.
                    </p>
                    <a href="{{ route('register.balita') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Daftarkan Buah Hati Sekarang</span>
                    </a>
                </div>
            @endforelse

            @if($balitas->hasPages())
                <div class="p-4 bg-white rounded-2xl border border-[#E2E8F0]">
                    {{ $balitas->links() }}
                </div>
            @endif
        </div>

    @else
        {{-- ====================================================================== --}}
        {{-- KHUSUS RUANG KADER & ADMINISTRATOR: REGISTRI DATABASE & MONITORING POSYANDU --}}
        {{-- ====================================================================== --}}
        <div class="space-y-6">

            <!-- Quick Filter Tabs Navigation -->
            <div class="flex items-center gap-2.5 overflow-x-auto pb-1 text-xs">
                <!-- Tab 1: Semua Balita -->
                <a href="{{ route('balita.index', array_merge(request()->query(), ['tab' => 'semua', 'page' => 1])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-bold transition shadow-2xs whitespace-nowrap border-2
                   {{ ($tab ?? 'semua') === 'semua' ? 'bg-[#163323] text-white border-[#163323]' : 'bg-white text-[#0F2418] border-[#163323]/15 hover:border-[#163323]' }}">
                    <svg class="w-3.5 h-3.5 {{ ($tab ?? 'semua') === 'semua' ? 'text-[#BAF817]' : 'text-[#166534]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Semua Balita</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ ($tab ?? 'semua') === 'semua' ? 'bg-[#BAF817] text-[#163323]' : 'bg-[#EDFBD3] text-[#0F2418]' }}">
                        {{ $totalSemua ?? 0 }}
                    </span>
                </a>

                <!-- Tab 2: Belum Ditimbang Bulan Ini (Sweeping) -->
                <a href="{{ route('balita.index', array_merge(request()->query(), ['tab' => 'belum_timbang', 'page' => 1])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-bold transition shadow-2xs whitespace-nowrap border-2
                   {{ ($tab ?? 'semua') === 'belum_timbang' ? 'bg-[#163323] text-white border-[#163323]' : 'bg-white text-[#0F2418] border-[#163323]/15 hover:border-[#163323]' }}">
                    <svg class="w-3.5 h-3.5 {{ ($tab ?? 'semua') === 'belum_timbang' ? 'text-[#BAF817]' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Belum Ditimbang Bulan Ini (Sweeping)</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ ($tab ?? 'semua') === 'belum_timbang' ? 'bg-[#BAF817] text-[#163323]' : 'bg-amber-100 text-amber-900 border border-amber-200' }}">
                        {{ $totalBelumTimbang ?? 0 }}
                    </span>
                </a>

                <!-- Tab 3: Perhatian Khusus (Stunting / Gizi Kurang) -->
                <a href="{{ route('balita.index', array_merge(request()->query(), ['tab' => 'perhatian_khusus', 'page' => 1])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-bold transition shadow-2xs whitespace-nowrap border-2
                   {{ ($tab ?? 'semua') === 'perhatian_khusus' ? 'bg-[#163323] text-white border-[#163323]' : 'bg-white text-[#0F2418] border-[#163323]/15 hover:border-[#163323]' }}">
                    <svg class="w-3.5 h-3.5 {{ ($tab ?? 'semua') === 'perhatian_khusus' ? 'text-[#BAF817]' : 'text-rose-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Perhatian Khusus (Stunting & Gizi)</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ ($tab ?? 'semua') === 'perhatian_khusus' ? 'bg-[#BAF817] text-[#163323]' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                        {{ $totalPerhatianKhusus ?? 0 }}
                    </span>
                </a>
            </div>

            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border-2 border-[#163323]/15 shadow-xs">
                <form method="GET" action="{{ route('balita.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="tab" value="{{ $tab ?? 'semua' }}">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#94A3B8]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berdasarkan nama balita atau NIK..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] transition">
                    </div>

                    @if(auth()->user()->isKader() && auth()->user()->posyandu)
                        <div class="px-4 py-2.5 rounded-xl bg-[#EDFBD3] border border-[#163323]/15 text-[#0F2418] text-xs font-bold flex items-center gap-2 flex-shrink-0">
                            <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Posyandu: {{ auth()->user()->posyandu->nama_posyandu }}</span>
                        </div>
                    @elseif(auth()->user()->isAdmin())
                        <div class="w-full sm:w-64">
                            <select name="posyandu_id" class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] transition">
                                <option value="">Semua Unit Posyandu</option>
                                @foreach($posyanduList as $pos)
                                    <option value="{{ $pos->id }}" {{ request('posyandu_id') == $pos->id ? 'selected' : '' }}>
                                        {{ $pos->nama_posyandu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#163323] text-white font-bold text-xs hover:bg-[#102419] transition shadow-xs flex items-center justify-center gap-1.5 flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Filter Data</span>
                    </button>
                </form>
            </div>

            <!-- Balita Table -->
            <div class="bg-white rounded-3xl border-2 border-[#163323]/15 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-[#475569] uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="py-3 px-4 min-w-[220px]">Nama Balita</th>
                                <th class="py-3 px-4 whitespace-nowrap">NIK</th>
                                <th class="py-3 px-4 text-center whitespace-nowrap">JK</th>
                                <th class="py-3 px-4 whitespace-nowrap">Tanggal Lahir</th>
                                <th class="py-3 px-4 whitespace-nowrap">Usia Saat Ini</th>
                                <th class="py-3 px-4 whitespace-nowrap min-w-[160px]">Posyandu</th>
                                <th class="py-3 px-4 min-w-[260px]">Status Pertumbuhan Terkini</th>
                                <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9]">
                            @forelse($balitas as $b)
                            @php
                                $sudahBulanIni = $b->pemeriksaanTerakhir && $b->pemeriksaanTerakhir->tanggal_pemeriksaan >= now()->startOfMonth();
                                $isStunting = $b->pemeriksaanTerakhir && in_array($b->pemeriksaanTerakhir->status_tb_u, ['pendek', 'sangat_pendek']);
                                $isWasting = $b->pemeriksaanTerakhir && in_array($b->pemeriksaanTerakhir->status_bb_tb, ['gizi_kurang', 'gizi_buruk']);
                            @endphp
                            <tr class="hover:bg-[#F8FAF8] transition group">
                                <td class="py-3.5 px-4 min-w-[220px]">
                                    <div class="flex items-center gap-3">
                                        @if($b->foto_url)
                                            <img src="{{ $b->foto_url }}" alt="{{ $b->nama_lengkap }}" class="w-10 h-10 rounded-2xl object-cover border border-[#163323]/20 shadow-2xs flex-shrink-0">
                                        @else
                                            <div class="w-10 h-10 rounded-2xl {{ $b->jenis_kelamin === 'L' ? 'bg-[#EDFBD3] text-[#0F2418]' : 'bg-[#FEF2F2] text-[#C2410C]' }} font-black text-xs flex items-center justify-center flex-shrink-0 border border-[#163323]/15">
                                                {{ strtoupper(substr($b->nama_lengkap, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('balita.show', $b) }}" class="font-bold text-[#0F2418] hover:text-[#166534] block truncate text-xs">
                                                {{ $b->nama_lengkap }}
                                            </a>
                                            <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                                @if($b->nama_panggilan)
                                                    <span class="text-[11px] text-[#64748B] block truncate">({{ $b->nama_panggilan }})</span>
                                                @endif
                                                @if(!$sudahBulanIni)
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-amber-300 text-amber-800 text-[10px] font-extrabold tracking-wide shadow-2xs" title="Perlu Kunjungan Rumah (Sweeping)">
                                                        <svg class="w-3 h-3 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                                        </svg>
                                                        <span>Sweeping</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-[#334155] whitespace-nowrap font-mono text-[11px]">{{ $b->nik ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-black text-[#0F2418] text-center whitespace-nowrap">{{ $b->jenis_kelamin }}</td>
                                <td class="py-3.5 px-4 text-[#334155] whitespace-nowrap">{{ $b->tanggal_lahir->format('d/m/Y') }}</td>
                                <td class="py-3.5 px-4 text-[#0F2418] font-semibold whitespace-nowrap">{{ $b->usia_formatted }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap min-w-[160px]">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-[#EDFBD3] border border-[#163323]/15 text-[#0F2418] text-[11px] font-bold shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span>{{ $b->posyandu?->nama_posyandu ?? '-' }}</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 min-w-[260px]">
                                    @if($b->pemeriksaanTerakhir)
                                        <div class="space-y-1.5">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                {{-- Status Gizi (BB/TB) --}}
                                                @if($b->pemeriksaanTerakhir->status_bb_tb === 'gizi_baik')
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#DCFCE7] text-[#15803D] shadow-2xs">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                                                        <span>{{ $b->pemeriksaanTerakhir->status_bb_tb_ringkas }}</span>
                                                    </span>
                                                @elseif(in_array($b->pemeriksaanTerakhir->status_bb_tb, ['berisiko_gizi_lebih', 'gizi_lebih', 'obesitas']))
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                                        <span>{{ $b->pemeriksaanTerakhir->status_bb_tb_ringkas }}</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FEF2F2] border border-rose-200 text-[#991B1B] shadow-2xs">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>
                                                        <span>{{ $b->pemeriksaanTerakhir->status_bb_tb_ringkas }}</span>
                                                    </span>
                                                @endif

                                                {{-- Indikator Stunting (TB/U) jika pendek / sangat pendek --}}
                                                @if($isStunting)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 border border-rose-200 text-rose-800 shadow-2xs">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                                        <span>{{ $b->pemeriksaanTerakhir->status_tb_u_ringkas }}</span>
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="flex items-center gap-1.5 text-[11px]">
                                                @if($sudahBulanIni)
                                                    <span class="inline-flex items-center gap-1 font-semibold text-[#15803D]">
                                                        <svg class="w-3.5 h-3.5 text-[#15803D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                        <span>Ditimbang bulan ini</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 font-semibold text-amber-700">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                        <span>Belum timbang bulan ini</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-[#F1F5F9] border border-[#CBD5E1] text-[#64748B] italic">
                                            <svg class="w-3 h-3 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>Belum diperiksa</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if(auth()->user()->isKader() && !$sudahBulanIni)
                                            <a href="{{ route('pemeriksaan.create', ['balita_id' => $b->id]) }}" 
                                               class="px-2.5 py-1.5 rounded-xl bg-[#163323] text-white font-bold text-[11px] hover:bg-[#102419] transition shadow-xs flex items-center gap-1">
                                                <span>+ Timbang</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('balita.show', $b) }}" class="px-3 py-1.5 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] font-bold hover:bg-[#163323] hover:text-white transition text-[11px] shadow-2xs">
                                            Buka KMS
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-[#64748B]">
                                    <p class="mb-3">Tidak ada data balita yang cocok dengan filter aktif saat ini.</p>
                                    @if(request()->filled('tab') && request('tab') !== 'semua')
                                        <a href="{{ route('balita.index') }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#163323] hover:text-white transition shadow-2xs">
                                            <span>Reset ke Semua Balita</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($balitas->hasPages())
                <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAF8]">
                    {{ $balitas->links() }}
                </div>
                @endif
            </div>

        </div>
    @endif

</div>
@endsection
