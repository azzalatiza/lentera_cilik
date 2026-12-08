{{-- Tampilan Buku KMS & Detail Balita | Data dikirim dari BalitaController::show() | Query tabel: balita, pemeriksaan, riwayat_imunisasi --}}
@extends('layouts.app')

@section('title', 'Buku KMS - ' . $balita->nama_lengkap)
@section('header_title', 'Buku KMS & Kurva Pertumbuhan')
@section('header_subtitle', 'Pemantauan berkala grafik antropometri dan status kesehatan anak.')

@section('topbar_actions')
<div class="flex items-center gap-2">
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border-2 border-[#163323]/25 text-[#0F2418] text-xs font-bold hover:bg-[#EDFBD3] hover:border-[#163323] transition shadow-xs cursor-pointer no-print">
        <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        <span>Cetak Kartu KMS (PDF)</span>
    </button>
    @if(auth()->user()->isKader())
    <a href="{{ route('pemeriksaan.create', ['balita_id' => $balita->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs no-print">
        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Catat Penimbangan Baru</span>
    </a>
    @endif
</div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <a href="{{ route('balita.index') }}" class="hover:text-[#0F2418] font-medium transition">Data Balita</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418] truncate max-w-xs">{{ $balita->nama_lengkap }}</span>
    </nav>

    <!-- KOP RESMI CETAK (Hanya Muncul Saat Print / PDF) -->
    <div class="print-only mb-6 pb-4 border-b-4 border-double border-black print-avoid-break">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-14 h-14 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-black text-2xl border-2 border-black">
                    LC
                </div>
                <div>
                    <span class="text-[9px] font-extrabold uppercase tracking-widest text-[#166534] block">KEMENTERIAN KESEHATAN RI • INTEGRASI LAYANAN PRIMER (ILP)</span>
                    <h1 class="text-base font-black uppercase tracking-tight text-[#0F2418]">SISTEM POSYANDU & PEMANTAUAN TUMBUH KEMBANG BALITA</h1>
                    <h2 class="text-sm font-extrabold text-gray-900">{{ $balita->posyandu?->nama_posyandu ?? 'UNIT POSYANDU' }}</h2>
                    <p class="text-[10px] text-gray-600">
                        Alamat: {{ $balita->posyandu?->alamat ?? '-' }}, RT {{ $balita->posyandu?->rt ?? '00' }} / RW {{ $balita->posyandu?->rw ?? '00' }}, Kel. {{ $balita->posyandu?->kelurahan_desa ?? '-' }}, Kec. {{ $balita->posyandu?->kecamatan ?? '-' }}, Kota {{ $balita->posyandu?->kota_kabupaten ?? '-' }}
                    </p>
                </div>
            </div>
            <div class="text-right text-[10px] text-gray-700">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EDFBD3] border border-[#163323]/30 font-black text-[#163323] text-[9px] mb-1">
                    DOKUMEN RESMI KESEHATAN
                </span>
                <p class="font-black text-black text-xs uppercase tracking-tight">KARTU MENUJU SEHAT (KMS)</p>
                <p class="font-medium">Standar Permenkes No. 2 Th 2020 / WHO</p>
                <p class="text-[9px] text-gray-500 mt-0.5">Dicetak: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>
    </div>
    <!-- Child Profile Card -->
    <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/20 shadow-xs space-y-5 print-avoid-break">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="relative group flex-shrink-0">
                    @if($balita->foto_url)
                        <img src="{{ $balita->foto_url }}" alt="{{ $balita->nama_lengkap }}" 
                             class="w-20 h-20 rounded-2xl object-cover border-2 border-[#163323]/20 ring-4 ring-[#EDFBD3] shadow-xs">
                    @else
                        <div class="w-20 h-20 rounded-2xl {{ $balita->jenis_kelamin === 'L' ? 'bg-[#163323] text-[#BAF817]' : 'bg-[#163323] text-[#FBCFE8]' }} font-bold text-2xl flex items-center justify-center shadow-xs border-2 border-[#163323]/20 ring-4 ring-[#EDFBD3]">
                            {{ strtoupper(substr($balita->nama_lengkap, 0, 1)) }}
                        </div>
                    @endif
                    <!-- Tombol Ganti Foto Avatar -->
                    <button type="button" onclick="document.getElementById('modalUpdateFotoBalita').classList.remove('hidden')" 
                            title="Perbarui Foto Balita"
                            class="absolute -bottom-1 -right-1 w-7 h-7 rounded-full bg-[#163323] text-[#BAF817] hover:bg-[#102419] flex items-center justify-center shadow-md transition cursor-pointer border-2 border-white no-print">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-black text-[#0F2418]">{{ $balita->nama_lengkap }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase
                            {{ $balita->jenis_kelamin === 'L' ? 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/20' : 'bg-[#FFF1F2] text-[#9F1239] border border-[#FFE4E6]' }}">
                            {{ $balita->jenis_kelamin_label }}
                        </span>
                    </div>
                    <p class="text-xs text-[#475569] mt-1 font-medium">
                        NIK: <strong class="text-[#0F2418]">{{ $balita->nik ?? 'Belum ada NIK' }}</strong> • No. KK: <strong class="text-[#0F2418]">{{ $balita->no_kartu_keluarga ?? '-' }}</strong>
                    </p>
                    <p class="text-xs text-[#334155] mt-0.5">
                        Lahir: {{ $balita->tempat_lahir }}, {{ $balita->tanggal_lahir->format('d F Y') }} (Usia saat ini: <strong class="text-[#0F2418] font-bold">{{ $balita->usia_formatted }}</strong>)
                    </p>
                </div>
            </div>

            <!-- Posyandu & Orang Tua Badge -->
            <div class="flex flex-col md:items-end gap-1.5 text-xs text-[#475569]">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-[#0F2418] font-bold">
                    <svg class="w-3.5 h-3.5 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $balita->posyandu?->nama_posyandu }}</span>
                </span>
                <div class="text-[11px]">
                    Orang Tua: 
                    @forelse($balita->orangTua as $ot)
                        <strong class="text-[#0F2418]">Ibu {{ $ot->nama_ibu }}</strong>
                    @empty
                        <span class="italic text-[#475569]">Belum ditautkan</span>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- HERO METRICS: Ringkasan Pengukuran Terkini & Status Tumbuh Kembang -->
        @if($latestPemeriksaan)
        <div class="pt-4 border-t-2 border-[#163323]/15">
            <div class="flex items-center justify-between mb-2.5">
                <span class="text-[11px] uppercase tracking-wider font-extrabold text-[#163323] flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#BAF817] animate-pulse"></span>
                    Status Pengukuran Terkini (Sesi {{ $latestPemeriksaan->tanggal_pemeriksaan->format('d M Y') }} • Usia {{ $latestPemeriksaan->usia_bulan }} Bulan)
                </span>
                <span class="text-[10px] text-[#475569]">Standar Permenkes No. 2 Th 2020</span>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Hero 1: Berat Badan Terkini + Tren N/T -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 hover:border-[#163323]/40 transition shadow-xs">
                    <span class="text-[10px] uppercase font-bold text-[#475569] block mb-0.5">Berat Badan</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-black text-[#0F2418]">{{ number_format($latestPemeriksaan->berat_badan, 2) }}</span>
                        <span class="text-xs font-bold text-[#475569]">kg</span>
                    </div>
                    @if($latestEvaluasi)
                        <div class="mt-1.5">
                            @if($latestEvaluasi['is_naik'])
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black bg-[#EDFBD3] text-[#166534] border border-[#163323]/20">
                                    <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    <span>{{ $latestEvaluasi['label'] }} ({{ $latestEvaluasi['delta_formatted'] }})</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]">
                                    <svg class="w-3 h-3 text-[#DC2626]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                    <span>{{ $latestEvaluasi['label'] }} ({{ $latestEvaluasi['delta_formatted'] }})</span>
                                </span>
                            @endif
                        </div>
                    @else
                        <span class="text-[10px] text-[#475569] block mt-1">BB Lahir: {{ number_format($balita->berat_badan_lahir, 2) }} kg</span>
                    @endif
                </div>

                <!-- Hero 2: Tinggi / Panjang Badan -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 hover:border-[#163323]/40 transition shadow-xs">
                    <span class="text-[10px] uppercase font-bold text-[#475569] block mb-0.5">Tinggi / Panjang Badan</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-black text-[#0F2418]">{{ number_format($latestPemeriksaan->tinggi_badan, 1) }}</span>
                        <span class="text-xs font-bold text-[#475569]">cm</span>
                    </div>
                    <div class="mt-1.5">
                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold capitalize bg-white text-[#0F2418] border border-[#163323]/20">
                            Posisi: {{ $latestPemeriksaan->cara_pengukuran_tinggi }}
                        </span>
                    </div>
                </div>

                <!-- Hero 3: Indikator Stunting (TB/U) -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 hover:border-[#163323]/40 transition shadow-xs">
                    <span class="text-[10px] uppercase font-bold text-[#475569] block mb-0.5">Deteksi Stunting (TB/U)</span>
                    <div class="mt-1">
                        @if($latestPemeriksaan->status_tb_u === 'normal' || $latestPemeriksaan->status_tb_u === 'tinggi')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-[#EDFBD3] text-[#166534] border border-[#163323]/20">
                                <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Normal (Bebas Stunting)</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]">
                                <svg class="w-3.5 h-3.5 text-[#DC2626]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>{{ $latestPemeriksaan->status_tb_u_label }}</span>
                            </span>
                        @endif
                    </div>
                    <span class="text-[10px] text-[#475569] block mt-1 font-medium">Z-Score: {{ number_format($latestPemeriksaan->z_score_tb_u, 2) }} SD</span>
                </div>

                <!-- Hero 4: Indikator Gizi (BB/TB) -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 hover:border-[#163323]/40 transition shadow-xs">
                    <span class="text-[10px] uppercase font-bold text-[#475569] block mb-0.5">Status Gizi (BB/TB)</span>
                    <div class="mt-1">
                        @if($latestPemeriksaan->status_bb_tb === 'gizi_baik')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-[#EDFBD3] text-[#166534] border border-[#163323]/20">
                                <span class="w-2 h-2 rounded-full bg-[#166534]"></span>
                                <span>Gizi Baik (Normal)</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]">
                                <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                                <span>{{ $latestPemeriksaan->status_bb_tb_label }}</span>
                            </span>
                        @endif
                    </div>
                    <span class="text-[10px] text-[#475569] block mt-1 font-medium">Z-Score: {{ number_format($latestPemeriksaan->z_score_bb_tb, 2) }} SD</span>
                </div>
            </div>
        </div>
        @else
        <!-- Baseline Awal Kelahiran (Ketika Belum Ada Pemeriksaan Sesi Posyandu) -->
        <div class="pt-4 border-t-2 border-[#163323]/15">
            <div class="flex items-center justify-between mb-2.5">
                <span class="text-[11px] uppercase tracking-wider font-extrabold text-[#163323] flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#BAF817]"></span>
                    Data Fisik Kelahiran (Titik Awal KMS & Pemantauan Posyandu)
                </span>
                <span class="text-[10px] text-[#64748B]">Standar Buku KIA & KMS Kemenkes RI</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <!-- BB Lahir -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15">
                    <span class="text-[10px] uppercase font-bold text-[#64748B] block mb-0.5">Berat Lahir</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-black text-[#0F2418]">{{ number_format($balita->berat_badan_lahir, 2) }}</span>
                        <span class="text-xs font-bold text-[#64748B]">kg</span>
                    </div>
                    <span class="text-[10px] text-[#166534] font-semibold block mt-1">Titik 0 Bulan KMS</span>
                </div>

                <!-- PB Lahir -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15">
                    <span class="text-[10px] uppercase font-bold text-[#64748B] block mb-0.5">Panjang Lahir</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-black text-[#0F2418]">{{ number_format($balita->panjang_badan_lahir, 1) }}</span>
                        <span class="text-xs font-bold text-[#64748B]">cm</span>
                    </div>
                    <span class="text-[10px] text-[#64748B] font-semibold block mt-1">Standar Neonatal</span>
                </div>

                <!-- Lingkar Kepala -->
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15">
                    <span class="text-[10px] uppercase font-bold text-[#64748B] block mb-0.5">Lingkar Kepala</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-black text-[#0F2418]">{{ $balita->lingkar_kepala_lahir ? number_format($balita->lingkar_kepala_lahir, 1) : '-' }}</span>
                        <span class="text-xs font-bold text-[#64748B]">cm</span>
                    </div>
                    <span class="text-[10px] text-[#64748B] font-semibold block mt-1">Pengukuran Awal</span>
                </div>

                <!-- Status Posyandu -->
                <div class="p-3.5 rounded-2xl bg-[#EDFBD3]/40 border-2 border-[#163323]/20 flex flex-col justify-center">
                    <span class="text-[10px] uppercase font-bold text-[#166534] block mb-0.5">Jadwal Timbang Posyandu</span>
                    <span class="text-xs font-bold text-[#0F2418] leading-tight">Menunggu Jadwal Bulan Ini</span>
                    <span class="text-[10px] text-[#475569] mt-0.5">Kader akan input saat penimbangan</span>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Panduan Klinis Standar Kemenkes RI Permenkes No. 2/2020 (Harmonized Collapsible Accordion) -->
    <div class="bg-white rounded-3xl border-2 border-[#163323]/15 shadow-2xs overflow-hidden no-print">
        <details class="group">
            <summary class="flex items-center justify-between p-4 sm:p-5 cursor-pointer select-none hover:bg-[#F8FAF8] transition">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] border border-[#163323]/20 flex items-center justify-center flex-shrink-0 font-bold shadow-2xs">
                        <svg class="w-5 h-5 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="font-bold text-xs sm:text-sm text-[#0F2418]">Panduan Klinis Standar Kemenkes RI: Penjelasan 3 Indikator Tumbuh Kembang</h4>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#EDFBD3] text-[#163323] border border-[#163323]/20">
                                Permenkes No. 2 Th 2020
                            </span>
                        </div>
                        <p class="text-[11px] text-[#64748B] mt-0.5">Klik untuk melihat bagaimana sistem Lentera Cilik membedakan Stunting (TB/U), Status Gizi (BB/TB), dan Kurva KMS (BB/U).</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 text-xs font-bold text-[#163323] pl-2 flex-shrink-0">
                    <span class="hidden sm:inline group-open:hidden">Buka Panduan</span>
                    <span class="hidden sm:inline group-open:inline">Tutup</span>
                    <svg class="w-4 h-4 text-[#163323] transition-transform duration-200 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </summary>

            <div class="px-5 pb-5 pt-1 border-t border-[#163323]/10">
                <p class="text-[#334155] leading-relaxed text-[11px] mb-3">
                    Sistem Lentera Cilik memantau kesehatan balita secara ilmiah dan objektif dengan membedakan 3 dimensi pengukuran yang saling melengkapi:
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="bg-[#F8FAF8] p-3.5 rounded-2xl border-2 border-[#163323]/15">
                        <div class="flex items-center gap-1.5 mb-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                            <span class="font-extrabold text-[#0F2418] text-xs">1. Deteksi Stunting (TB/U)</span>
                        </div>
                        <p class="text-[11px] text-[#475569] leading-relaxed">
                            Mengukur <strong>tinggi/panjang badan menurut umur</strong> untuk mendeteksi kegagalan pertumbuhan linier kronis. Status <strong>Bebas Stunting (Normal)</strong> menunjukkan tinggi badan anak bertumbuh optimal sesuai usia standar WHO.
                        </p>
                    </div>
                    <div class="bg-[#F8FAF8] p-3.5 rounded-2xl border-2 border-[#163323]/15">
                        <div class="flex items-center gap-1.5 mb-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                            <span class="font-extrabold text-[#0F2418] text-xs">2. Status Gizi (BB/TB - Wasting)</span>
                        </div>
                        <p class="text-[11px] text-[#475569] leading-relaxed">
                            Mengukur <strong>proporsi berat badan terhadap tinggi badan saat ini</strong> (kondisi akut). Status <strong>Gizi Baik (Normal)</strong> berarti massa tubuh anak seimbang dan proporsional (bebas gizi kurang atau kurus).
                        </p>
                    </div>
                    <div class="bg-[#F8FAF8] p-3.5 rounded-2xl border-2 border-[#163323]/15">
                        <div class="flex items-center gap-1.5 mb-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#DC2626]"></span>
                            <span class="font-extrabold text-[#0F2418] text-xs">3. Kurva KMS & Garis Merah (BB/U)</span>
                        </div>
                        <p class="text-[11px] text-[#475569] leading-relaxed">
                            Grafik memantau <strong>kenaikan berat badan bulanan</strong>. Titik & garis hijau tua adalah pertumbuhan ananda di dalam <strong>Pita Hijau Normal</strong>. <strong>Garis Merah (BGM / -3 SD)</strong> adalah batas bawah kritis tanda bahaya berat badan sangat kurang.
                        </p>
                    </div>
                </div>
            </div>
        </details>
    </div>

    <!-- PANDUAN VISUAL CEPAT: CARA MEMBACA KURVA KMS (STANDAR KEMENKES RI) -->
    <div class="bg-gradient-to-br from-white to-[#F8FAF8] rounded-3xl p-5 sm:p-6 border-2 border-[#163323]/20 shadow-xs space-y-4 no-print">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#163323]/10">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-black text-sm shadow-xs">
                    💡
                </span>
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-[#0F2418]">Panduan Cepat: Cara Membaca Kurva KMS (3 Detik Paham)</h3>
                    <p class="text-xs text-[#475569]">Standar Buku KIA Kementerian Kesehatan RI — Cukup lihat <strong>Zona Warna</strong> & <strong>Arah Kenaikan</strong>.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#163323] border border-[#163323]/20 w-fit">
                ✓ Standar Buku KIA Kemenkes
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            <!-- 1. Pita Hijau -->
            <div class="bg-white p-4 rounded-2xl border-2 border-[#166534]/25 shadow-2xs hover:shadow-xs transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#DCFCE7] text-[#166534] font-black text-[11px]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A]"></span>
                        1. PITA HIJAU
                    </span>
                    <span class="text-[10px] font-bold text-[#166534] bg-[#F0FDF4] px-2 py-0.5 rounded-full">IDEAL & SEHAT</span>
                </div>
                <h4 class="font-bold text-xs text-[#0F2418] mb-1">Zona Normal (+2 s/d -2 SD)</h4>
                <p class="text-[11px] text-[#475569] leading-relaxed">
                    Titik berat badan balita berada di dalam pita hijau. Artinya pertumbuhan ananda <strong>sehat, normal, dan ideal</strong>. Pertahankan nutrisi & ASI/makanan bergizi seimbang!
                </p>
            </div>

            <!-- 2. Pita Kuning -->
            <div class="bg-white p-4 rounded-2xl border-2 border-[#D97706]/30 shadow-2xs hover:shadow-xs transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FEF3C7] text-[#92400E] font-black text-[11px]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#D97706]"></span>
                        2. PITA KUNING
                    </span>
                    <span class="text-[10px] font-bold text-[#92400E] bg-[#FFFBEB] px-2 py-0.5 rounded-full">WASPADA</span>
                </div>
                <h4 class="font-bold text-xs text-[#0F2418] mb-1">Batas Kurang (-2 s/d -3 SD)</h4>
                <p class="text-[11px] text-[#475569] leading-relaxed">
                    Titik mendekati garis batas bawah. Tanda <strong>waspada gizi kurang</strong>. Perlu tingkatkan porsi makan tinggi kalori & protein hewani (telur, ikan, daging) serta konseling PMT kader.
                </p>
            </div>

            <!-- 3. Garis Merah (BGM) -->
            <div class="bg-white p-4 rounded-2xl border-2 border-[#DC2626]/30 shadow-2xs hover:shadow-xs transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FEE2E2] text-[#991B1B] font-black text-[11px]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#DC2626]"></span>
                        3. GARIS MERAH
                    </span>
                    <span class="text-[10px] font-bold text-[#991B1B] bg-[#FEF2F2] px-2 py-0.5 rounded-full">RUJUK SEGERA</span>
                </div>
                <h4 class="font-bold text-xs text-[#0F2418] mb-1">Bawah Garis Merah (BGM / -3 SD)</h4>
                <p class="text-[11px] text-[#475569] leading-relaxed">
                    Titik berada di bawah garis merah. Merupakan <strong>tanda bahaya gizi buruk/sangat kurang</strong>. Balita <strong>wajib segera dirujuk ke Puskesmas/Dokter</strong> untuk penanganan medis.
                </p>
            </div>

            <!-- 4. Arah Garis (N vs T) -->
            <div class="bg-white p-4 rounded-2xl border-2 border-[#163323]/25 shadow-2xs hover:shadow-xs transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EDFBD3] text-[#163323] font-black text-[11px]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                        4. ARAH GARIS (N/T)
                    </span>
                    <span class="text-[10px] font-bold text-[#163323] bg-[#F8FAF8] px-2 py-0.5 rounded-full">KUNCI UTAMA</span>
                </div>
                <h4 class="font-bold text-xs text-[#0F2418] mb-1">Naik (N) vs Tidak Naik (T)</h4>
                <p class="text-[11px] text-[#475569] leading-relaxed">
                    <strong class="text-[#16A34A]">↗️ Naik (N)</strong>: Garis menanjak mengikuti lengkungan pita $\rightarrow$ Tumbuh baik.<br>
                    <strong class="text-[#DC2626]">➡️/↘️ Tidak Naik (T)</strong>: Garis datar atau turun. Jika <strong>2 kali berturut-turut (2T)</strong>, segera konsultasi ke Bidan Posyandu!
                </p>
            </div>
        </div>
    </div>

    <!-- Interactive KMS Chart with Tab Switcher (KMS Berat Badan vs Stunting Tinggi Badan) -->
    <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/20 shadow-xs space-y-4 print-avoid-break">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span id="chartTypeBadge" class="w-7 h-7 rounded-lg bg-[#163323] text-[#BAF817] flex items-center justify-center font-black text-xs">KMS</span>
                    <h3 id="chartTitle" class="font-extrabold text-sm sm:text-base text-[#0F2418]">Buku KMS Digital — Kurva Pertumbuhan Berat Badan terhadap Usia (BB/U)</h3>
                </div>
                <p id="chartSubtitle" class="text-xs text-[#475569] mt-0.5">Standar Antropometri Kemenkes RI & WHO (Pita Hijau Normal, Batas Kuning Waspada -2 SD, & Garis Merah BGM -3 SD)</p>
            </div>

            <!-- Tab Switcher & Clean Control -->
            <div class="flex flex-wrap items-center gap-2 no-print">
                <div class="inline-flex p-1 bg-[#F1F5F2] rounded-2xl border border-[#163323]/15">
                    <button type="button" id="tabBtnBb" onclick="switchChartMode('bb')"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-[#163323] text-[#BAF817] shadow-xs cursor-pointer">
                        <span>⚖️</span>
                        <span>Kurva KMS (Berat Badan)</span>
                    </button>
                    <button type="button" id="tabBtnTb" onclick="switchChartMode('tb')"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-[#475569] hover:text-[#0F2418] cursor-pointer">
                        <span>📏</span>
                        <span>Kurva Stunting (Tinggi Badan)</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Dynamic Legend Badges Harmonized -->
        <div id="legendContainerBb" class="flex flex-wrap items-center gap-2 text-xs font-bold pt-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#163323] text-white shadow-2xs">
                <span class="w-2.5 h-2.5 rounded-full bg-[#BAF817]"></span>
                <span>BB Ananda (kg)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#DCFCE7] text-[#166534] border border-[#BBF7D0] shadow-2xs">
                <span class="w-3 h-2 rounded-xs bg-[#22C55E]/40 border border-[#16A34A]"></span>
                <span>Pita Hijau Normal (+2 s/d -2 SD)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FEF9C3] text-[#854D0E] border border-[#FEF08A] shadow-2xs">
                <span class="w-3 h-2 rounded-xs bg-[#F59E0B]/30 border border-[#D97706]"></span>
                <span>Pita Kuning Waspada (-2 SD)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FEE2E2] text-[#991B1B] border border-[#FECACA] shadow-2xs">
                <span class="w-3 h-1 rounded-xs bg-[#DC2626]"></span>
                <span>Garis Merah BGM (-3 SD)</span>
            </span>
        </div>

        <div id="legendContainerTb" class="hidden flex-wrap items-center gap-2 text-xs font-bold pt-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#1E40AF] text-white shadow-2xs">
                <span class="w-2.5 h-2.5 rounded-full bg-[#93C5FD]"></span>
                <span>Tinggi Ananda (cm)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#DBEAFE] text-[#1E40AF] border border-[#BFDBFE] shadow-2xs">
                <span class="w-3 h-2 rounded-xs bg-[#3B82F6]/30 border border-[#2563EB]"></span>
                <span>Tinggi Normal WHO (+2 s/d -2 SD)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FEF9C3] text-[#854D0E] border border-[#FEF08A] shadow-2xs">
                <span class="w-3 h-1 rounded-xs bg-[#D97706]"></span>
                <span>Batas Pendek / Stunting (-2 SD)</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FEE2E2] text-[#991B1B] border border-[#FECACA] shadow-2xs">
                <span class="w-3 h-1 rounded-xs bg-[#DC2626]"></span>
                <span>Sangat Pendek / Severely Stunted (-3 SD)</span>
            </span>
        </div>

        <div class="relative h-80 sm:h-96 w-full">
            <canvas id="kmsChart"></canvas>
        </div>

        <!-- Quick Info Footer under Chart -->
        <div class="pt-2 border-t border-[#163323]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-[#475569]">
            <div class="flex items-center gap-2 no-print">
                <span class="font-bold text-[#0F2418]">💡 Tips:</span>
                <span>Arahkan kursor atau sentuh titik grafik untuk melihat detail penimbangan dan status pertumbuhan per bulan.</span>
            </div>
            @if($latestPemeriksaan)
            <div class="inline-flex items-center gap-1.5 font-bold text-[#163323] bg-[#EDFBD3] px-3 py-1 rounded-xl w-fit">
                <span>Penimbangan Terkini:</span>
                <span>Usia {{ $latestPemeriksaan->usia_bulan }} bln • BB {{ number_format($latestPemeriksaan->berat_badan, 2, ',', '.') }} kg ({{ $latestEvaluasi['label'] ?? 'N' }})</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Monthly Anthropometry Measurements Table -->
    <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/20 shadow-xs print-avoid-break">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-sm text-[#0F2418]">Riwayat Penimbangan & Status Gizi</h3>
                <p class="text-xs text-[#475569]">Standar Antropometri Anak Kemenkes RI / WHO</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-xl bg-[#F8FAF8] border border-[#163323]/15 text-[#0F2418]">
                {{ $balita->pemeriksaan->count() }} Kali Penimbangan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b-2 border-[#163323]/20 bg-[#F8FAF8] text-[#475569] uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Usia</th>
                        <th class="py-3 px-3">BB (kg)</th>
                        <th class="py-3 px-3">TB (cm)</th>
                        <th class="py-3 px-3">Posisi</th>
                        <th class="py-3 px-3">Hasil KMS (N/T)</th>
                        <th class="py-3 px-3">Status BB/U</th>
                        <th class="py-3 px-3">Deteksi Stunting</th>
                        <th class="py-3 px-3">Status Gizi</th>
                        <th class="py-3 px-3">Vit A</th>
                        <th class="py-3 px-3 no-print">Dokumentasi</th>
                        <th class="py-3 px-3">Petugas Kader</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#163323]/15">
                    @forelse($balita->pemeriksaan as $p)
                    @php $eval = $evaluasiRiwayat[$p->id] ?? null; @endphp
                    <tr class="hover:bg-[#EDFBD3]/25 transition">
                        <td class="py-3.5 px-3 font-bold text-[#0F2418] whitespace-nowrap">{{ $p->tanggal_pemeriksaan->format('d/m/Y') }}</td>
                        <td class="py-3.5 px-3 text-[#334155] font-semibold whitespace-nowrap">{{ $p->usia_bulan }} bln</td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <div class="inline-flex items-baseline gap-1">
                                <span class="font-semibold text-[13px] text-[#0F2418] tabular-nums tracking-tight">
                                    {{ number_format($p->berat_badan, 2, ',', '.') }}
                                </span>
                                <span class="text-[10px] font-medium text-[#64748B]">kg</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <div class="inline-flex items-baseline gap-1">
                                <span class="font-semibold text-[13px] text-[#0F2418] tabular-nums tracking-tight">
                                    {{ number_format($p->tinggi_badan, 1, ',', '.') }}
                                </span>
                                <span class="text-[10px] font-medium text-[#64748B]">cm</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 capitalize text-[#475569] text-[11px]">{{ $p->cara_pengukuran_tinggi }}</td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if($eval)
                                @if($eval['is_naik'])
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-[#EDFBD3] text-[#166534] border border-[#163323]/20" title="{{ $eval['catatan'] }}">
                                        <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                        <span>N ({{ $eval['delta_formatted'] }})</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]" title="{{ $eval['catatan'] }}">
                                        <svg class="w-3 h-3 text-[#DC2626]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                        <span>T ({{ $eval['delta_formatted'] }})</span>
                                    </span>
                                @endif
                            @else
                                <span class="text-[#64748B] text-[10px] italic">Awal</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="text-[11px] font-bold text-[#1E293B] block">{{ $p->status_bb_u_ringkas }}</span>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold shadow-2xs
                                {{ $p->status_tb_u === 'normal' || $p->status_tb_u === 'tinggi' ? 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/20' : 'bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA]' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $p->status_tb_u === 'normal' || $p->status_tb_u === 'tinggi' ? 'bg-[#16A34A]' : 'bg-[#DC2626]' }}"></span>
                                <span>{{ $p->status_tb_u_ringkas }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold shadow-2xs
                                {{ $p->status_bb_tb === 'gizi_baik' ? 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/20' : 'bg-[#FEF2F2] text-[#991B1B] border border-[#FECACA]' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $p->status_bb_tb === 'gizi_baik' ? 'bg-[#16A34A]' : 'bg-[#DC2626]' }}"></span>
                                <span>{{ $p->status_bb_tb_ringkas }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if($p->pemberian_vitamin_a !== 'tidak')
                                <span class="px-2 py-0.5 rounded-full bg-[#EDFBD3] text-[#163323] text-[10px] font-black uppercase border border-[#163323]/30">
                                    {{ $p->pemberian_vitamin_a }}
                                </span>
                            @else
                                <span class="text-[#94A3B8] text-[11px]">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap no-print">
                            @if($p->foto_url)
                                <button type="button" onclick="showPhotoModal('{{ $p->foto_url }}', 'Dokumentasi Timbang: {{ addslashes($balita->nama_lengkap) }} ({{ $p->tanggal_pemeriksaan->format('d/m/Y') }})')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-[#EDFBD3] text-[#163323] font-bold text-[10px] hover:bg-[#BAF817] transition border border-[#163323]/20 shadow-xs cursor-pointer" title="Lihat Foto Dokumentasi Timbang">
                                    <svg class="w-3.5 h-3.5 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Foto</span>
                                </button>
                            @else
                                <span class="text-[#CBD5E1] text-[11px]">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if($p->kader_id === auth()->id())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#EDFBD3] text-[#163323] border border-[#163323]/25 shadow-2xs" title="Diperiksa oleh Anda">
                                    <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $p->kader?->name }} (Anda)</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#475569]">
                                    <svg class="w-3 h-3 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>{{ $p->kader?->name ?? 'Kader Posyandu' }}</span>
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-10 px-4">
                            <div class="max-w-md mx-auto text-center space-y-2">
                                <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center mx-auto shadow-xs border border-[#163323]/20">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <h4 class="font-bold text-xs text-[#0F2418]">Belum Ada Riwayat Penimbangan Bulanan</h4>
                                <p class="text-[11px] text-[#64748B] leading-relaxed">
                                    Data antropometri si kecil akan otomatis tercatat di sini setiap kali ananda hadir dan ditimbang pada jadwal Posyandu bulanan.
                                </p>
                                @if(auth()->user()->isKader())
                                <div class="pt-2">
                                    <a href="{{ route('pemeriksaan.create', ['balita_id' => $balita->id]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                                        <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>Input Penimbangan Perdana</span>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Immunization History -->
    <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/20 shadow-xs print-avoid-break">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-sm text-[#0F2418]">Riwayat Imunisasi & Vaksinasi</h3>
                <p class="text-xs text-[#475569]">Pemberian vaksin sesuai jadwal imunisasi dasar lengkap</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-xl bg-[#F8FAF8] border border-[#163323]/15 text-[#0F2418]">
                {{ $balita->riwayatImunisasi->count() }} Vaksin Diterima
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @forelse($balita->riwayatImunisasi as $ri)
                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15">
                    <div class="flex items-center justify-between text-xs font-bold text-[#0F2418]">
                        <span>{{ $ri->jenisImunisasi?->nama_vaksin }}</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-md bg-[#EDFBD3] text-[#163323] border border-[#163323]/20 uppercase font-black">Diberikan</span>
                    </div>
                    <p class="text-[11px] text-[#475569] mt-1">Tanggal: {{ $ri->tanggal_imunisasi->format('d/m/Y') }} (Usia: {{ $ri->usia_saat_vaksin_bulan }} bln)</p>
                    <div class="flex items-center justify-between text-[10px] text-[#475569] mt-0.5">
                        <span>Batch: <strong class="font-mono text-[#0F2418]">{{ $ri->nomor_batch_vaksin ?? '-' }}</strong></span>
                        @if($ri->petugas_id === auth()->id())
                            <span class="font-bold text-[#166534] bg-[#EDFBD3] px-2 py-0.5 rounded-full border border-[#163323]/15">✓ {{ $ri->petugas?->name }} (Anda)</span>
                        @else
                            <span class="text-[#64748B]">Oleh: {{ $ri->petugas?->name ?? 'Petugas' }}</span>
                        @endif
                    </div>
                    @if($ri->foto_url)
                        <div class="mt-2.5 pt-2 border-t border-[#CBD5E1]/40 flex items-center justify-between no-print">
                            <span class="text-[10px] text-[#166534] font-bold">Bukti Foto Tersedia</span>
                            <button type="button" onclick="showPhotoModal('{{ $ri->foto_url }}', 'Bukti Vaksin: {{ addslashes($ri->jenisImunisasi?->nama_vaksin) }} - {{ addslashes($balita->nama_lengkap) }}')"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-[#EDFBD3] text-[#0F2418] font-bold text-[10px] hover:bg-[#BAF817] transition border border-[#163323]/20 cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Lihat Foto</span>
                            </button>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-3 text-center py-6 bg-[#F8FAF8] rounded-2xl border-2 border-[#163323]/15">
                    <p class="text-xs font-semibold text-[#0F2418]">Belum Ada Riwayat Imunisasi Tercatat</p>
                    <p class="text-[11px] text-[#64748B] mt-0.5">Catatan imunisasi dasar akan diperbarui otomatis oleh kader saat vaksinasi dilaksanakan di Posyandu.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- LEMBAR PENGESAHAN CETAK (Hanya Muncul Saat Print / PDF) -->
    <div class="print-only mt-10 pt-6 border-t-2 border-black text-xs print-avoid-break">
        <div class="grid grid-cols-2 gap-12 text-center">
            <div>
                <p class="text-gray-700 font-semibold mb-20">Orang Tua / Wali Balita,</p>
                <p class="font-bold border-b border-black inline-block min-w-56 pb-1">
                    {{ $balita->orangTua->first()?->nama_ibu ? 'Ibu ' . $balita->orangTua->first()->nama_ibu : '................................................' }}
                </p>
                <p class="text-[10px] text-gray-500 mt-1">Tanda Tangan & Nama Terang</p>
            </div>
            <div>
                <p class="text-gray-700 font-semibold mb-20">Kader / Tenaga Kesehatan Posyandu,</p>
                <p class="font-bold border-b border-black inline-block min-w-56 pb-1">
                    {{ auth()->user()->isKader() ? auth()->user()->name : '................................................' }}
                </p>
                <p class="text-[10px] text-gray-500 mt-1">Petugas Posyandu / Bidan Desa</p>
            </div>
        </div>
        <div class="mt-8 pt-2 border-t border-gray-300 text-[9px] text-gray-500 flex justify-between">
            <span>Sistem Informasi Posyandu & Tumbuh Kembang Lentera Cilik</span>
            <span>Standar Kemenkes RI No. 2 Tahun 2020 • Kurva Standar WHO</span>
        </div>
    </div>
</div>

<!-- Modal Update Foto Profil Balita -->
<div id="modalUpdateFotoBalita" class="hidden no-print fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 border border-[#E2EBE5] shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2EBE5] mb-4">
            <h4 class="font-bold text-sm text-[#0F2418]">Perbarui Foto Balita</h4>
            <button type="button" onclick="document.getElementById('modalUpdateFotoBalita').classList.add('hidden')"
                    class="w-7 h-7 rounded-full bg-[#F8FAF8] text-[#475569] hover:text-[#0F2418] flex items-center justify-center text-xs font-bold">
                ✕
            </button>
        </div>

        <form action="{{ route('balita.update_foto', $balita) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="flex flex-col items-center gap-3">
                <div class="w-24 h-24 rounded-2xl bg-[#EDFBD3] border-2 border-dashed border-[#BAF817] overflow-hidden flex items-center justify-center shadow-xs">
                    <img id="previewAvatarBaru" src="{{ $balita->foto_url ?? '#' }}" alt="Preview" class="w-full h-full object-cover {{ $balita->foto_url ? '' : 'hidden' }}">
                    <div id="placeholderAvatarBaru" class="text-center p-2 {{ $balita->foto_url ? 'hidden' : '' }}">
                        <svg class="w-8 h-8 mx-auto text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-[9px] text-[#475569] block mt-1">Pilih Foto</span>
                    </div>
                </div>
                <div class="w-full">
                    <label for="input_foto_profil" class="block text-xs font-bold text-[#0F2418] mb-1 text-center">Pilih File Foto Baru</label>
                    <input type="file" id="input_foto_profil" name="foto_profil" required accept="image/*" onchange="previewNewAvatar(this)"
                        class="w-full text-xs text-[#475569] file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#163323] file:text-white hover:file:bg-[#102419] cursor-pointer">
                    <p class="text-[10px] text-[#475569] mt-1.5 text-center">Format: JPG, PNG, WEBP. Maksimal 3MB.</p>
                </div>
            </div>

            <div class="pt-3 border-t border-[#E2EBE5] flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalUpdateFotoBalita').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-[#334155] text-xs font-semibold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs">
                    Simpan Foto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Lightbox Preview Foto Dokumentasi -->
<div id="modalPhotoPreview" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 border border-[#E2EBE5] shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2EBE5] mb-3">
            <h4 id="photoModalTitle" class="font-bold text-sm text-[#0F2418] truncate">Dokumentasi Pelayanan</h4>
            <button type="button" onclick="document.getElementById('modalPhotoPreview').classList.add('hidden')"
                    class="w-8 h-8 rounded-full bg-[#F8FAF8] text-[#475569] hover:text-[#0F2418] flex items-center justify-center font-bold text-xs">
                ✕
            </button>
        </div>
        <div class="rounded-2xl overflow-hidden bg-black/5 border border-[#CBD5E1]/40 flex items-center justify-center max-h-[70vh]">
            <img id="photoModalImg" src="" alt="Dokumentasi" class="w-full h-auto max-h-[65vh] object-contain">
        </div>
    </div>
</div>

<script>
    function previewNewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('previewAvatarBaru');
                const placeholder = document.getElementById('placeholderAvatarBaru');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function showPhotoModal(url, title) {
        document.getElementById('photoModalImg').src = url;
        document.getElementById('photoModalTitle').innerText = title || 'Dokumentasi Foto';
        document.getElementById('modalPhotoPreview').classList.remove('hidden');
    }

    let kmsChartInstance = null;
    let currentMode = 'bb';
    const chartData = @json($chartData);

    const bbDatasets = [
        {
            label: 'BB Ananda (kg)',
            data: chartData.bb,
            borderColor: '#163323',
            backgroundColor: '#BAF817',
            borderWidth: 3.5,
            pointBackgroundColor: '#BAF817',
            pointBorderColor: '#163323',
            pointBorderWidth: 2.5,
            pointRadius: 6,
            pointHoverRadius: 9,
            pointHoverBackgroundColor: '#FFFFFF',
            pointHoverBorderColor: '#163323',
            pointHoverBorderWidth: 3,
            tension: 0.35,
            spanGaps: true,
            order: 1,
            zIndex: 10,
        },
        {
            label: 'WHO +2 SD (Batas Atas)',
            data: chartData.who_plus2,
            borderColor: '#16A34A',
            borderWidth: 1.5,
            borderDash: [5, 4],
            pointRadius: 0,
            tension: 0.35,
            fill: 3,
            backgroundColor: 'rgba(34, 197, 94, 0.16)',
            order: 2,
        },
        {
            label: 'WHO Median (Ideal Rata-Rata)',
            data: chartData.who_median,
            borderColor: '#15803D',
            borderWidth: 1.8,
            borderDash: [3, 3],
            pointRadius: 0,
            tension: 0.35,
            fill: false,
            order: 3,
        },
        {
            label: 'WHO -2 SD (Batas Waspada)',
            data: chartData.who_minus2,
            borderColor: '#D97706',
            borderWidth: 1.8,
            borderDash: [5, 4],
            pointRadius: 0,
            tension: 0.35,
            fill: 4,
            backgroundColor: 'rgba(245, 158, 11, 0.14)',
            order: 4,
        },
        {
            label: 'WHO -3 SD (Garis Merah BGM)',
            data: chartData.who_minus3,
            borderColor: '#DC2626',
            borderWidth: 2.5,
            pointRadius: 0,
            tension: 0.35,
            fill: 'origin',
            backgroundColor: 'rgba(239, 68, 68, 0.08)',
            order: 5,
        }
    ];

    const tbDatasets = [
        {
            label: 'Tinggi Ananda (cm)',
            data: chartData.tb,
            borderColor: '#1E40AF',
            backgroundColor: '#93C5FD',
            borderWidth: 3.5,
            pointBackgroundColor: '#93C5FD',
            pointBorderColor: '#1E40AF',
            pointBorderWidth: 2.5,
            pointRadius: 6,
            pointHoverRadius: 9,
            pointHoverBackgroundColor: '#FFFFFF',
            pointHoverBorderColor: '#1E40AF',
            pointHoverBorderWidth: 3,
            tension: 0.35,
            spanGaps: true,
            order: 1,
            zIndex: 10,
        },
        {
            label: 'WHO +2 SD (Tinggi Lebih)',
            data: chartData.who_tb_plus2,
            borderColor: '#2563EB',
            borderWidth: 1.5,
            borderDash: [5, 4],
            pointRadius: 0,
            tension: 0.35,
            fill: 3,
            backgroundColor: 'rgba(59, 130, 246, 0.12)',
            order: 2,
        },
        {
            label: 'WHO Median (Tinggi Standar)',
            data: chartData.who_tb_median,
            borderColor: '#0284C7',
            borderWidth: 1.8,
            borderDash: [3, 3],
            pointRadius: 0,
            tension: 0.35,
            fill: false,
            order: 3,
        },
        {
            label: 'WHO -2 SD (Batas Stunting)',
            data: chartData.who_tb_minus2,
            borderColor: '#D97706',
            borderWidth: 1.8,
            borderDash: [5, 4],
            pointRadius: 0,
            tension: 0.35,
            fill: 4,
            backgroundColor: 'rgba(245, 158, 11, 0.14)',
            order: 4,
        },
        {
            label: 'WHO -3 SD (Sangat Pendek / Severely Stunted)',
            data: chartData.who_tb_minus3,
            borderColor: '#DC2626',
            borderWidth: 2.5,
            pointRadius: 0,
            tension: 0.35,
            fill: 'origin',
            backgroundColor: 'rgba(239, 68, 68, 0.08)',
            order: 5,
        }
    ];

    function switchChartMode(mode) {
        if (!kmsChartInstance || currentMode === mode) return;
        currentMode = mode;

        const btnBb = document.getElementById('tabBtnBb');
        const btnTb = document.getElementById('tabBtnTb');
        const title = document.getElementById('chartTitle');
        const subtitle = document.getElementById('chartSubtitle');
        const badge = document.getElementById('chartTypeBadge');
        const legendBb = document.getElementById('legendContainerBb');
        const legendTb = document.getElementById('legendContainerTb');

        if (mode === 'bb') {
            btnBb.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-[#163323] text-[#BAF817] shadow-xs';
            btnTb.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-[#475569] hover:text-[#0F2418]';
            title.innerText = 'Buku KMS Digital — Kurva Pertumbuhan Berat Badan terhadap Usia (BB/U)';
            subtitle.innerText = 'Standar Antropometri Kemenkes RI & WHO (Pita Hijau Normal, Batas Kuning Waspada -2 SD, & Garis Merah BGM -3 SD)';
            badge.innerText = 'KMS';
            badge.className = 'w-7 h-7 rounded-lg bg-[#163323] text-[#BAF817] flex items-center justify-center font-black text-xs';
            legendBb.classList.remove('hidden');
            legendBb.classList.add('flex');
            legendTb.classList.remove('flex');
            legendTb.classList.add('hidden');

            kmsChartInstance.data.datasets = bbDatasets;
            kmsChartInstance.options.scales.y.title.text = 'Berat Badan (kg)';
            kmsChartInstance.options.scales.y.title.color = '#163323';
            kmsChartInstance.options.scales.y.suggestedMin = 0;
            delete kmsChartInstance.options.scales.y.suggestedMax;
        } else {
            btnTb.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-[#1E40AF] text-white shadow-xs';
            btnBb.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-[#475569] hover:text-[#0F2418]';
            title.innerText = 'Kurva Pertumbuhan Tinggi Badan terhadap Usia (TB/U) — Deteksi Stunting';
            subtitle.innerText = 'Standar Antropometri WHO & Permenkes RI (Zona Normal, Batas Pendek / Stunting -2 SD, & Sangat Pendek -3 SD)';
            badge.innerText = 'TB';
            badge.className = 'w-7 h-7 rounded-lg bg-[#1E40AF] text-white flex items-center justify-center font-black text-xs';
            legendTb.classList.remove('hidden');
            legendTb.classList.add('flex');
            legendBb.classList.remove('flex');
            legendBb.classList.add('hidden');

            kmsChartInstance.data.datasets = tbDatasets;
            kmsChartInstance.options.scales.y.title.text = 'Tinggi Badan (cm)';
            kmsChartInstance.options.scales.y.title.color = '#1E40AF';
            kmsChartInstance.options.scales.y.suggestedMin = 40;
        }

        kmsChartInstance.update();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('kmsChart');
        if (!ctx) return;

        kmsChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: bbDatasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        filter: function(tooltipItem) {
                            return tooltipItem.datasetIndex === 0 && tooltipItem.raw !== null;
                        },
                        backgroundColor: '#163323',
                        titleColor: '#BAF817',
                        titleFont: { weight: 'bold', size: 12 },
                        bodyFont: { size: 11, weight: '500' },
                        padding: 12,
                        cornerRadius: 14,
                        boxPadding: 6,
                        callbacks: {
                            title: function(items) {
                                if (!items || !items.length) return '';
                                const idx = items[0].dataIndex;
                                const meta = currentMode === 'bb' ? chartData.meta_bb[idx] : chartData.meta_tb[idx];
                                if (meta && meta.active) {
                                    return `📅 ${meta.label_usia} (${meta.tanggal})`;
                                }
                                return `📅 Bulan ke-${idx}`;
                            },
                            label: function(item) {
                                const idx = item.dataIndex;
                                if (currentMode === 'bb') {
                                    const meta = chartData.meta_bb[idx];
                                    if (!meta || !meta.active) return '';
                                    return [
                                        `⚖️ Berat Badan: ${meta.bb.toFixed(2).replace('.', ',')} kg`,
                                        `📈 Status KMS: ${meta.hasil_label}`,
                                        `🛡️ Zona: ${meta.zona}`
                                    ];
                                } else {
                                    const meta = chartData.meta_tb[idx];
                                    if (!meta || !meta.active) return '';
                                    return [
                                        `📏 Tinggi Badan: ${meta.tb.toFixed(1).replace('.', ',')} cm`,
                                        `🛡️ Deteksi Stunting: ${meta.status_tb}`
                                    ];
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Berat Badan (kg)', color: '#163323', font: { weight: 'bold', size: 12 } },
                        grid: { color: 'rgba(22, 51, 35, 0.08)' },
                        suggestedMin: 0,
                    },
                    x: {
                        grid: { color: 'rgba(22, 51, 35, 0.05)' },
                        ticks: {
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 14,
                            font: { size: 10 }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
