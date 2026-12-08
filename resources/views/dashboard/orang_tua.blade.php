{{-- Tampilan Dashboard Orang Tua | Query data anak, progres imunisasi & jadwal posyandu dari DashboardController::orangTuaDashboard() --}}
@extends('layouts.app')

@section('title', 'Dashboard Pantauan Buah Hati')
@section('header_title', 'Ruang Pantauan Buah Hati')
@section('header_subtitle', 'Pantau grafik pertumbuhan fisik, status gizi stunting, riwayat imunisasi, dan agenda posyandu ananda.')

@section('topbar_actions')
<div class="flex items-center gap-2">
    <a href="{{ route('register.balita') }}" 
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs whitespace-nowrap">
        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>+ Daftarkan Buah Hati</span>
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Welcome Greeting & Parent Context Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-extrabold text-2xl shadow-md flex-shrink-0 border border-[#163323]">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg sm:text-xl font-black text-[#0F2418]">Halo, Bunda / Ayah {{ auth()->user()->name }}! 👋</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-[#EDFBD3] text-[#163323] border border-[#163323]/15">
                        Orang Tua / Wali
                    </span>
                    @if(isset($posyanduUtama) && $posyanduUtama)
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-[#163323] text-[#BAF817] shadow-xs">
                            <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ $posyanduUtama->nama_posyandu }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#64748B] mt-1.5 leading-relaxed">
                    Selamat datang di buku pantauan digital Lentera Cilik. Pantau kurva pertumbuhan si kecil dan pastikan ananda rutin hadir di Posyandu setiap bulan.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0 self-start md:self-auto">
            <a href="{{ route('jadwal.index') }}" 
               class="px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#163323] hover:text-white transition shadow-2xs flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Lihat Jadwal Posyandu</span>
            </a>
        </div>
    </div>

    <!-- Widget Countdown & Pengingat Posyandu Terdekat -->
    @if(isset($jadwalTerdekat) && $jadwalTerdekat)
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs relative overflow-hidden">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <!-- Left: Informasi Detail Jadwal & Persiapan -->
                <div class="space-y-4 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide bg-[#163323] text-[#BAF817]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Sesi Posyandu Terdekat
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/15">
                            {{ $jadwalTerdekat->posyandu?->nama_posyandu }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-base sm:text-lg font-black text-[#0F2418]">
                            {{ $jadwalTerdekat->tema_kegiatan }}
                        </h3>
                        <p class="text-xs text-[#64748B] mt-0.5">
                            Pastikan ananda hadir untuk pemantauan rutin antropometri dan perlindungan kesehatan.
                        </p>
                    </div>

                    <!-- Meta Information Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0]">
                            <div class="w-8 h-8 rounded-xl bg-white text-[#166534] flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-2xs border border-[#E2E8F0]">
                                📅
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] text-[#64748B] font-semibold block">Tanggal</span>
                                <span class="text-xs font-bold text-[#0F2418] truncate block">
                                    {{ $jadwalTerdekat->tanggal_pelaksanaan->translatedFormat('l, d M Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0]">
                            <div class="w-8 h-8 rounded-xl bg-white text-[#166534] flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-2xs border border-[#E2E8F0]">
                                ⏰
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] text-[#64748B] font-semibold block">Waktu</span>
                                <span class="text-xs font-bold text-[#0F2418] truncate block">
                                    {{ substr($jadwalTerdekat->jam_mulai, 0, 5) }} - {{ substr($jadwalTerdekat->jam_selesai, 0, 5) }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0]">
                            <div class="w-8 h-8 rounded-xl bg-white text-[#166534] flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-2xs border border-[#E2E8F0]">
                                📍
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] text-[#64748B] font-semibold block">Lokasi</span>
                                <span class="text-xs font-bold text-[#0F2418] truncate block">
                                    {{ $jadwalTerdekat->lokasi ?? $jadwalTerdekat->posyandu?->alamat ?? 'Balai RW / Posyandu' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Checklist Persiapan Orang Tua -->
                    <div class="pt-2 border-t border-[#F1F5F9]">
                        <span class="text-[11px] font-bold text-[#0F2418] block mb-1.5">Tips Persiapan Menuju Posyandu:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px] text-[#475569]">
                            <div class="flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full bg-[#EDFBD3] text-[#163323] flex items-center justify-center text-[10px] font-bold flex-shrink-0">✓</span>
                                <span>Bawa <strong>Buku KIA fisik</strong></span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full bg-[#EDFBD3] text-[#163323] flex items-center justify-center text-[10px] font-bold flex-shrink-0">✓</span>
                                <span>Pakaian nyaman & ringan</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full bg-[#EDFBD3] text-[#163323] flex items-center justify-center text-[10px] font-bold flex-shrink-0">✓</span>
                                <span>Datang tepat waktu</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Countdown Card -->
                <div class="w-full lg:w-64 bg-[#163323] text-white rounded-3xl p-6 border-2 border-[#BAF817]/30 flex flex-col justify-between items-center text-center shadow-md flex-shrink-0">
                    <span class="text-[10px] font-black uppercase tracking-widest text-[#BAF817]">
                        STATUS HITUNG MUNDUR
                    </span>

                    <div class="my-3">
                        @if($selisihHariJadwal === 0)
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#BAF817] text-[#163323] text-xs font-black animate-pulse mb-1">
                                <span class="w-2 h-2 rounded-full bg-[#163323]"></span>
                                HARI INI
                            </div>
                            <span class="text-xl font-black block text-white">Sesi Dibuka!</span>
                            <span class="text-[10px] text-white/80 block mt-0.5">Segera hadir ke lokasi</span>
                        @elseif($selisihHariJadwal === 1)
                            <span class="text-4xl font-black text-[#BAF817] block tracking-tight">BESOK</span>
                            <span class="text-xs font-bold text-white block mt-0.5">Siapkan Buku KIA Nanti Malam</span>
                        @elseif($selisihHariJadwal > 1)
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-5xl font-black text-[#BAF817] tracking-tight">{{ $selisihHariJadwal }}</span>
                                <span class="text-sm font-extrabold text-white">Hari</span>
                            </div>
                            <span class="text-[11px] font-semibold text-white/80 block mt-0.5">Menuju Hari Penimbangan</span>
                        @else
                            <span class="text-lg font-bold text-[#BAF817] block">Selesai</span>
                            <span class="text-[11px] text-white/80 block mt-0.5">Menunggu jadwal bulan berikutnya</span>
                        @endif
                    </div>

                    <a href="{{ route('jadwal.index') }}" 
                       class="w-full py-2.5 px-3 rounded-xl bg-[#BAF817] text-[#163323] text-xs font-bold hover:bg-[#A6E210] transition shadow-xs flex items-center justify-center gap-1">
                        <span>Lihat Semua Jadwal</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Quick Stats Cards for Parents -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- 1. Total Balita -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex items-center gap-4 transition">
            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center flex-shrink-0 shadow-2xs border border-[#163323]/15">
                <svg class="w-6 h-6 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-bold text-[#64748B] uppercase tracking-wider block">Buah Hati Terdaftar</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-3xl font-black text-[#0F2418]">{{ $totalBalita }}</span>
                    <span class="text-xs text-[#64748B] font-semibold">Anak</span>
                </div>
                <span class="inline-flex items-center gap-1 text-[11px] text-[#166534] font-bold mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#16A34A]"></span>
                    <span>KMS Digital Aktif</span>
                </span>
            </div>
        </div>

        <!-- 2. Status Penimbangan Bulan Ini -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex items-center gap-4 transition">
            <div class="w-12 h-12 rounded-2xl {{ $totalBalita > 0 && $belumDitimbangBulanIniCount === 0 ? 'bg-[#EDFBD3] text-[#166534] border border-[#163323]/15' : 'bg-[#FEF9C3] text-[#854D0E] border border-[#FEF08A]' }} flex items-center justify-center flex-shrink-0 shadow-2xs">
                @if($totalBalita > 0 && $belumDitimbangBulanIniCount === 0)
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                @endif
            </div>
            <div>
                <span class="text-[10px] font-bold text-[#64748B] uppercase tracking-wider block">Timbang Bulan Ini</span>
                <div class="flex items-baseline gap-1.5 mt-0.5">
                    @if($totalBalita > 0 && $belumDitimbangBulanIniCount === 0)
                        <span class="text-sm font-black text-[#166534]">Sudah Hadir ✓</span>
                    @elseif($totalBalita > 0)
                        <span class="text-sm font-black text-[#0F2418]">{{ $belumDitimbangBulanIniCount }} Belum Ditimbang</span>
                    @else
                        <span class="text-sm font-semibold text-[#64748B]">-</span>
                    @endif
                </div>
                <span class="text-[11px] text-[#64748B] block mt-0.5">
                    Bulan {{ \Carbon\Carbon::now()->isoFormat('MMMM Y') }}
                </span>
            </div>
        </div>

        <!-- 3. Status Gizi Terkini -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex items-center gap-4 transition">
            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center flex-shrink-0 shadow-2xs border border-[#163323]/15">
                <svg class="w-6 h-6 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-bold text-[#64748B] uppercase tracking-wider block">Status Gizi Si Kecil</span>
                <div class="mt-1">
                    @if($balitas->isNotEmpty() && $balitas->first()->pemeriksaanTerakhir)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-extrabold shadow-2xs
                            {{ $balitas->first()->pemeriksaanTerakhir->status_bb_tb === 'gizi_baik' ? 'bg-[#EDFBD3] text-[#166534] border border-[#163323]/20' : 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $balitas->first()->pemeriksaanTerakhir->status_bb_tb === 'gizi_baik' ? 'bg-[#16A34A]' : 'bg-[#DC2626]' }}"></span>
                            <span>{{ $balitas->first()->pemeriksaanTerakhir->status_bb_tb_ringkas }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F8FAF8] text-[#64748B] border border-[#CBD5E1]">
                            <span>Menunggu Timbang</span>
                        </span>
                    @endif
                </div>
                <span class="text-[11px] text-[#64748B] block mt-0.5">Standar Antropometri WHO</span>
            </div>
        </div>

        <!-- 4. Unit Posyandu Rujukan -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex items-center gap-4 transition">
            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center flex-shrink-0 shadow-2xs border border-[#163323]/15">
                <svg class="w-6 h-6 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-bold text-[#64748B] uppercase tracking-wider block">Unit Posyandu</span>
                <span class="text-xs font-bold text-[#0F2418] block truncate mt-0.5">
                    {{ $posyanduUtama->nama_posyandu ?? 'Belum Ditentukan' }}
                </span>
                <span class="text-[11px] text-[#64748B] block truncate">
                    @if($posyanduUtama)
                        RW {{ $posyanduUtama->rw ?? '-' }}, Kel. {{ $posyanduUtama->kelurahan_desa ?? '-' }}
                    @else
                        Daftarkan di posyandu binaan
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Children Monitoring Cards Section -->
    <div>
        <div class="flex items-center justify-between pb-3 mb-5 border-b border-[#F1F5F9]">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                    <h3 class="text-base font-extrabold text-[#0F2418]">Pemantauan Tumbuh Kembang Buah Hati</h3>
                </div>
                <p class="text-xs text-[#64748B] mt-0.5">Profil pertumbuhan antropometri dan riwayat KMS balita yang terhubung dengan akun Anda</p>
            </div>
            <a href="{{ route('register.balita') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border-2 border-[#163323]/20 text-[#0F2418] text-xs font-bold hover:bg-[#EDFBD3] hover:border-[#163323] transition shadow-2xs">
                <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Tambah Balita</span>
            </a>
        </div>

        <div class="grid grid-cols-1 {{ $balitas->count() > 1 ? 'lg:grid-cols-2' : '' }} gap-6">
            @forelse($balitas as $anak)
                @php
                    $terakhir = $anak->pemeriksaanTerakhir;
                @endphp
                <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/20 shadow-xs flex flex-col justify-between hover:shadow-md transition space-y-5">
                    <div>
                        <!-- Header Ananda -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-[#163323]/10 gap-3">
                            <div class="flex items-center gap-3.5">
                                @if($anak->foto_url)
                                    <img src="{{ $anak->foto_url }}" alt="{{ $anak->nama_lengkap }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-[#163323]/20 ring-4 ring-[#EDFBD3] shadow-xs flex-shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-extrabold text-2xl shadow-xs border-2 border-[#163323]/20 ring-4 ring-[#EDFBD3] flex-shrink-0
                                        {{ $anak->jenis_kelamin === 'L' ? 'bg-[#163323] text-[#BAF817]' : 'bg-[#163323] text-[#FBCFE8]' }}">
                                        {{ strtoupper(substr($anak->nama_lengkap, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-black text-lg text-[#0F2418]">{{ $anak->nama_lengkap }}</h4>
                                        @if($anak->nama_panggilan)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#F8FAF8] text-[#163323] border border-[#163323]/15">
                                                Panggilan: {{ $anak->nama_panggilan }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                            {{ $anak->jenis_kelamin === 'L' ? 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/20' : 'bg-[#FFF1F2] text-[#9F1239] border border-[#FFE4E6]' }}">
                                            {{ $anak->jenis_kelamin_label }}
                                        </span>
                                        <span class="text-xs text-[#64748B]">
                                            Usia <strong class="text-[#0F2418]">{{ $anak->usia_formatted }}</strong>
                                            <span class="mx-1">•</span> Lahir: {{ $anak->tanggal_lahir->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-1.5 flex-shrink-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#F8FAF8] border border-[#163323]/15 text-[#0F2418] font-bold text-xs">
                                    <svg class="w-3.5 h-3.5 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $anak->posyandu?->nama_posyandu ?? 'Posyandu' }}</span>
                                </span>

                                @if($anak->sudah_ditimbang_bulan_ini)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#166534] border border-[#163323]/20 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Sudah Timbang Bulan Ini</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#FEF9C3] text-[#854D0E] border border-[#FEF08A] shadow-2xs">
                                        <span class="w-2 h-2 rounded-full bg-[#D97706] animate-pulse"></span>
                                        <span>Belum Timbang Bulan Ini</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Data Pengukuran Terakhir / Baseline Awal -->
                        <div class="my-4">
                            @if($terakhir)
                                <!-- Ketika Ada Catatan Penimbangan -->
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-3.5">
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                        <span class="text-[10px] text-[#64748B] font-bold uppercase block">Berat Badan</span>
                                        <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                            <span class="text-xl font-black text-[#0F2418]">{{ number_format($terakhir->berat_badan, 2) }}</span>
                                            <span class="text-xs font-bold text-[#64748B]">kg</span>
                                        </div>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                        <span class="text-[10px] text-[#64748B] font-bold uppercase block">Panjang / Tinggi</span>
                                        <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                            <span class="text-xl font-black text-[#0F2418]">{{ number_format($terakhir->tinggi_badan, 1) }}</span>
                                            <span class="text-xs font-bold text-[#64748B]">cm</span>
                                        </div>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                        <span class="text-[10px] text-[#64748B] font-bold uppercase block">Lingkar Kepala</span>
                                        <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                            <span class="text-xl font-black text-[#0F2418]">{{ $terakhir->lingkar_kepala ?? '-' }}</span>
                                            <span class="text-xs font-bold text-[#64748B]">cm</span>
                                        </div>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                        <span class="text-[10px] text-[#64748B] font-bold uppercase block">Lingkar Lengan</span>
                                        <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                            <span class="text-xl font-black text-[#0F2418]">{{ $terakhir->lingkar_lengan ?? '-' }}</span>
                                            <span class="text-xs font-bold text-[#64748B]">cm</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Gizi Klinis Bar -->
                                <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 space-y-2.5 text-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[#64748B] font-semibold">Deteksi Stunting (TB/U):</span>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-extrabold shadow-2xs
                                            {{ in_array($terakhir->status_tb_u, ['pendek', 'sangat_pendek']) ? 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' : 'bg-[#EDFBD3] text-[#166534] border border-[#163323]/20' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ in_array($terakhir->status_tb_u, ['pendek', 'sangat_pendek']) ? 'bg-[#DC2626]' : 'bg-[#16A34A]' }}"></span>
                                            <span>{{ $terakhir->status_tb_u_label }}</span>
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[#64748B] font-semibold">Status Gizi (BB/TB - Wasting):</span>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-extrabold shadow-2xs
                                            {{ $terakhir->status_bb_tb === 'gizi_baik' ? 'bg-[#EDFBD3] text-[#166534] border border-[#163323]/20' : 'bg-[#FEF2F2] text-[#DC2626] border border-[#FECACA]' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $terakhir->status_bb_tb === 'gizi_baik' ? 'bg-[#16A34A]' : 'bg-[#DC2626]' }}"></span>
                                            <span>{{ $terakhir->status_bb_tb_label }}</span>
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between pt-1 border-t border-[#163323]/10 text-[11px] text-[#64748B]">
                                        <span>Timbang Terakhir: <strong class="text-[#0F2418]">{{ $terakhir->tanggal_pemeriksaan->format('d M Y') }}</strong> (Usia {{ $terakhir->usia_bulan }} Bulan)</span>
                                        <span>Petugas: <strong class="text-[#0F2418]">{{ $terakhir->petugas?->name ?? 'Kader Posyandu' }}</strong></span>
                                    </div>
                                </div>
                            @else
                                <!-- Ketika Balita Baru Mendaftar / Belum Ada Penimbangan (Tampilkan Data Baseline Kelahiran) -->
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] uppercase tracking-wider font-extrabold text-[#163323] flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-[#BAF817]"></span>
                                            Data Fisik Kelahiran (Baseline Standar KMS)
                                        </span>
                                        <span class="text-[10px] text-[#64748B]">Standar Buku KIA Kemenkes RI</span>
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                        <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                            <span class="text-[10px] text-[#64748B] font-bold uppercase block">Berat Lahir</span>
                                            <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                                <span class="text-xl font-black text-[#0F2418]">{{ number_format($anak->berat_badan_lahir, 2) }}</span>
                                                <span class="text-xs font-bold text-[#64748B]">kg</span>
                                            </div>
                                            <span class="text-[10px] text-[#166534] font-semibold block mt-0.5">Titik 0 Bln KMS</span>
                                        </div>
                                        <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                            <span class="text-[10px] text-[#64748B] font-bold uppercase block">Panjang Lahir</span>
                                            <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                                <span class="text-xl font-black text-[#0F2418]">{{ number_format($anak->panjang_badan_lahir, 1) }}</span>
                                                <span class="text-xs font-bold text-[#64748B]">cm</span>
                                            </div>
                                            <span class="text-[10px] text-[#64748B] font-semibold block mt-0.5">Standar Neonatal</span>
                                        </div>
                                        <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                            <span class="text-[10px] text-[#64748B] font-bold uppercase block">Lingkar Kepala</span>
                                            <div class="flex items-baseline justify-center gap-0.5 mt-0.5">
                                                <span class="text-xl font-black text-[#0F2418]">{{ $anak->lingkar_kepala_lahir ? number_format($anak->lingkar_kepala_lahir, 1) : '-' }}</span>
                                                <span class="text-xs font-bold text-[#64748B]">cm</span>
                                            </div>
                                            <span class="text-[10px] text-[#64748B] font-semibold block mt-0.5">Pengukuran Awal</span>
                                        </div>
                                        <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/15 text-center">
                                            <span class="text-[10px] text-[#64748B] font-bold uppercase block">Buku KIA Fisik</span>
                                            <div class="mt-1">
                                                @if($anak->memiliki_buku_kia)
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-black bg-[#EDFBD3] text-[#166534] border border-[#163323]/20">
                                                        <span>Tersedia ✓</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#F8FAF8] text-[#64748B] border border-[#CBD5E1]">
                                                        <span>Belum Ada</span>
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="text-[10px] text-[#64748B] font-semibold block mt-0.5">Gol. {{ $anak->golongan_darah ?? '-' }}</span>
                                        </div>
                                    </div>

                                    <!-- Banner Ajakan Hangat Posyandu -->
                                    <div class="p-4 rounded-2xl bg-[#EDFBD3]/50 border-2 border-[#163323]/15 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-2xs">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-[#163323] text-[#BAF817] flex items-center justify-center flex-shrink-0 font-bold shadow-xs">
                                                <svg class="w-5 h-5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div>
                                                <h5 class="text-xs font-bold text-[#0F2418]">Menunggu Sesi Penimbangan Perdana Bulan Ini</h5>
                                                <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                                    Mari hadirkan ananda ke <strong>{{ $anak->posyandu?->nama_posyandu ?? 'Posyandu' }}</strong> agar grafik kurva KMS digital dan evaluasi status gizi anak mulai aktif dipantau.
                                                </p>
                                            </div>
                                        </div>
                                        <a href="{{ route('jadwal.index') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-[#163323]/20 text-[#0F2418] text-xs font-bold hover:bg-[#163323] hover:text-white transition flex-shrink-0 shadow-2xs">
                                            Cek Jadwal
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Action Card -->
                    <div class="pt-4 border-t-2 border-[#163323]/10 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div class="flex items-center gap-2 text-xs text-[#64748B]">
                            <span class="w-2 h-2 rounded-full bg-[#166534]"></span>
                            <span>Buku KIA & KMS Digital • Standar Kemenkes RI</span>
                        </div>
                        <a href="{{ route('balita.show', $anak->id) }}" 
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs group">
                            <span>Buka KMS Digital & Grafik Kurva</span>
                            <svg class="w-4 h-4 text-[#BAF817] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 rounded-3xl bg-white border-2 border-[#163323]/15 text-center space-y-3 col-span-2">
                    <div class="w-16 h-16 rounded-full bg-[#EDFBD3] text-[#163323] flex items-center justify-center mx-auto text-2xl font-bold shadow-xs border border-[#163323]/20">
                        👶
                    </div>
                    <h4 class="font-extrabold text-base text-[#0F2418]">Belum Ada Buah Hati yang Terdaftar</h4>
                    <p class="text-xs text-[#64748B] max-w-md mx-auto">
                        Daftarkan si kecil untuk mulai memantau grafik tumbuh kembang, riwayat imunisasi, dan status gizi secara real-time.
                    </p>
                    <a href="{{ route('register.balita') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Daftarkan Buah Hati Sekarang</span>
                    </a>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection