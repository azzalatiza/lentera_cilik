{{-- Tampilan Dashboard Kader Posyandu | Query statistik, deteksi 2T & jadwal diambil dari DashboardController::kaderDashboard() --}}
@extends('layouts.app')

@section('title', 'Ruang Kerja Kader Posyandu')
@section('header_title', 'Ruang Kerja Kader Posyandu')
@section('header_subtitle', 'Pantau tumbuh kembang balita, deteksi stunting, kelola penimbangan bulanan, dan jadwal posyandu.')

@section('topbar_actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('balita.create') }}" 
       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#F8FAF8] hover:border-[#163323] transition shadow-xs whitespace-nowrap">
        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        <span>Balita Baru</span>
    </a>
    <a href="{{ route('pemeriksaan.create') }}" 
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs whitespace-nowrap">
        <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span>Catat Timbang (Meja 2 & 3)</span>
    </a>
    <a href="{{ route('pemeriksaan.laporan_bulanan') }}" 
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#EDFBD3] hover:border-[#163323] transition shadow-xs whitespace-nowrap">
        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span>Laporan Bulanan (PDF)</span>
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Welcome Greeting & Posyandu Assignment Banner -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-black text-2xl shadow-md flex-shrink-0 border border-[#163323]">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg sm:text-xl font-black text-[#0F2418]">Selamat Bertugas, {{ auth()->user()->name }}! 👋</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#EDFBD3] text-[#163323] border border-[#163323]/15">
                        Kader Aktif
                    </span>
                    @if(auth()->user()->posyandu)
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-[#163323] text-[#BAF817] shadow-xs">
                            <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ auth()->user()->posyandu->nama_posyandu }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#64748B] mt-1.5 leading-relaxed">
                    @if(auth()->user()->posyandu)
                        Wilayah Pelayanan: <strong>{{ auth()->user()->posyandu->nama_posyandu }}</strong> (RT {{ auth()->user()->posyandu->rt ?? '-' }} / RW {{ auth()->user()->posyandu->rw ?? '-' }}, Kel. {{ auth()->user()->posyandu->kelurahan_desa }}).
                    @else
                        Mari pastikan setiap balita di wilayah Posyandu terpantau tumbuh kembangnya, terhindar dari stunting, dan mendapatkan imunisasi lengkap.
                    @endif
                </p>

                <div class="flex items-center gap-2 mt-3 flex-wrap">
                    @if(isset($rekanKader) && $rekanKader->isNotEmpty())
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-[11px] font-bold text-[#475569] flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Tim Kader Bertugas:
                            </span>
                            @foreach($rekanKader as $rk)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $rk->id === auth()->id() ? 'bg-[#163323] text-white shadow-xs' : 'bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/15' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $rk->id === auth()->id() ? 'bg-[#BAF817]' : 'bg-[#163323]' }}"></span>
                                    {{ $rk->name }} {{ $rk->id === auth()->id() ? '(Anda)' : '' }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#163323] border border-[#163323]/20 shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Kontribusi Anda Bulan Ini: <strong>{{ $ditimbangOlehSayaBulanIni ?? 0 }} Balita</strong> diperiksa oleh Anda</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Status Service Badge -->
        <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end justify-between gap-2.5 flex-shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-[#F1F5F9]">
            <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-sm">
                    ✓
                </div>
                <div>
                    <span class="text-[10px] text-[#64748B] font-bold uppercase tracking-wider block">Standar Pelayanan</span>
                    <span class="text-xs font-black text-[#0F2418]">Alur 5 Meja Posyandu Kemenkes</span>
                </div>
            </div>
            <a href="{{ route('jadwal.index') }}" class="text-xs font-bold text-[#166534] hover:text-[#0F2418] transition flex items-center gap-1">
                <span>Lihat Agenda Pelayanan</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>

    <!-- 4 Key Operational Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Metric 1: Total Balita Terbina -->
        <div class="bg-white p-6 rounded-3xl border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDFBD3] text-[#163323] border border-[#163323]/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#163323]"></span>
                        Balita Binaan
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ $totalBalita ?? 0 }}
                </div>
                <div class="flex items-center gap-2 mt-2 text-xs text-[#64748B]">
                    <span>👦 {{ $balitaLaki ?? 0 }} Laki-laki</span>
                    <span>•</span>
                    <span>👧 {{ $balitaPerempuan ?? 0 }} Perempuan</span>
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs">
                <a href="{{ route('balita.index') }}" class="font-bold text-[#166534] hover:text-[#0F2418] transition flex items-center gap-1">
                    <span>Lihat Seluruh Balita</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Metric 2: Penimbangan Bulan Ini (Capaian D/S) -->
        <div class="bg-white p-6 rounded-3xl border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDFBD3] text-[#163323] border border-[#163323]/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#163323]"></span>
                        Capaian D/S
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">{{ $ditimbangBulanIni ?? 0 }}</span>
                    <span class="text-xs text-[#64748B] font-semibold">dari {{ $totalBalita ?? 0 }} Balita</span>
                </div>
                <!-- Progress bar D/S -->
                <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner mt-2.5">
                    <div class="bg-[#163323] h-full rounded-full transition-all duration-500" style="width: {{ $persentaseDitimbang ?? 0 }}%"></div>
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span>Capaian: <strong class="text-[#0F2418]">{{ $persentaseDitimbang ?? 0 }}%</strong></span>
                <span class="text-[#DC2626] font-bold">{{ $belumDitimbangCount ?? 0 }} Belum Hadir</span>
            </div>
        </div>

        <!-- Metric 3: Pemantauan Stunting (TB/U) -->
        <div class="bg-white p-6 rounded-3xl border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($totalStunting ?? 0) > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/20' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ ($totalStunting ?? 0) > 0 ? 'bg-amber-600' : 'bg-[#163323]' }}"></span>
                        Kasus Stunting
                    </span>
                    <div class="w-11 h-11 rounded-2xl {{ ($totalStunting ?? 0) > 0 ? 'bg-amber-100 text-amber-800' : 'bg-[#EDFBD3] text-[#163323]' }} flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black {{ ($totalStunting ?? 0) > 0 ? 'text-[#D97706]' : 'text-[#166534]' }} tracking-tight">
                    {{ $totalStunting ?? 0 }}
                </div>
                <p class="text-xs text-[#64748B] mt-1.5">
                    {{ ($totalStunting ?? 0) > 0 ? 'Balita pendek / sangat pendek' : 'Semua balita terpantau normal' }}
                </p>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs">
                <span class="text-[#64748B]">Standar WHO</span>
                <span class="px-2.5 py-0.5 rounded-full {{ ($totalStunting ?? 0) > 0 ? 'bg-[#FEE2E2] text-[#DC2626]' : 'bg-[#EDFBD3] text-[#166534] border border-[#163323]/20' }} font-bold text-[10px]">
                    {{ ($totalStunting ?? 0) > 0 ? 'Butuh Intervensi' : 'Aman' }}
                </span>
            </div>
        </div>

        <!-- Metric 4: Status Gizi Akut (BB/TB) -->
        <div class="bg-white p-6 rounded-3xl border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDFBD3] text-[#163323] border border-[#163323]/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#163323]"></span>
                        Status Gizi
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ $totalGiziBaik ?? 0 }} <span class="text-xs font-semibold text-[#64748B]">Gizi Baik</span>
                </div>
                <p class="text-xs text-[#64748B] mt-1.5">
                    {{ $totalWasting ?? 0 }} Balita Gizi Kurang / Wasting
                </p>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span>Intervensi PMT Lokal</span>
                <span class="font-bold text-[#166534]">Pemberdayaan</span>
            </div>
        </div>

    </div>

    <!-- Peringatan Klinis Bahaya 2T Standar Buku KIA -->
    @if(isset($balita2T) && $balita2T->isNotEmpty())
    <div class="bg-gradient-to-br from-[#FFF5F5] via-white to-[#FFF8F8] rounded-3xl p-6 sm:p-7 border-2 border-rose-300 shadow-xs space-y-5">
        <!-- Header Banner: Rapi, Terpadu & Tegas -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-rose-200/80">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-extrabold text-base sm:text-lg text-rose-950">Peringatan Klinis Bahaya 2T: Prioritas Rujukan ke Puskesmas</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-rose-600 text-white tracking-wide shadow-2xs">
                            🚨 Wajib Rujukan
                        </span>
                    </div>
                    <p class="text-xs text-[#475569] mt-1 leading-relaxed">
                        Sesuai petunjuk teknis <strong>Buku KIA Kemenkes RI</strong>, balita di bawah ini mengalami <strong>2 kali berturut-turut berat badan tidak naik (2T)</strong>. Kader dianjurkan segera memberikan konseling PMT dan merujuk balita ke dokter / petugas gizi Puskesmas.
                    </p>
                </div>
            </div>
            <span class="px-3.5 py-1.5 rounded-xl text-xs font-black bg-rose-100 text-rose-900 border border-rose-300 self-start sm:self-auto flex-shrink-0 shadow-2xs whitespace-nowrap">
                {{ $balita2T->count() }} Balita Kritis 2T
            </span>
        </div>

        <!-- Grid Kartu 2T: Responsif, Proporsional & Bebas Ruang Kosong Canggung -->
        <div class="grid grid-cols-1 {{ $balita2T->count() === 1 ? 'lg:grid-cols-1' : ($balita2T->count() === 2 ? 'md:grid-cols-2' : 'md:grid-cols-2 lg:grid-cols-3') }} gap-4">
            @foreach($balita2T as $b)
                <div class="p-5 rounded-2xl bg-white border-2 border-rose-200/90 hover:border-rose-400 flex flex-col justify-between space-y-4 shadow-sm hover:shadow-md transition">
                    <div>
                        <!-- Header Kartu: Avatar, Identitas Balita & Badge 2T -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-2xl bg-rose-50 border-2 border-rose-200 overflow-hidden flex items-center justify-center flex-shrink-0 shadow-2xs">
                                    @if($b->foto_url)
                                        <img src="{{ $b->foto_url }}" alt="{{ $b->nama_lengkap }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-black text-rose-700 text-base">{{ strtoupper(substr($b->nama_lengkap, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('balita.show', $b->id) }}" class="font-extrabold text-sm sm:text-base text-[#0F2418] hover:text-rose-700 block truncate" title="{{ $b->nama_lengkap }}">
                                        {{ $b->nama_lengkap }}
                                    </a>
                                    <div class="flex items-center gap-2 text-xs text-[#64748B] mt-0.5 flex-wrap">
                                        <span class="font-semibold">{{ $b->jenis_kelamin_label }}</span>
                                        <span>•</span>
                                        <span>Usia {{ $b->usia_formatted }}</span>
                                        @if($b->orangTua->first()?->nama_ibu)
                                            <span>•</span>
                                            <span>Ibu: <strong class="text-[#334155]">{{ $b->orangTua->first()->nama_ibu }}</strong></span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-rose-600 text-white flex-shrink-0 shadow-xs flex items-center gap-1">
                                <span>⚠️</span>
                                <span>Kritis 2T</span>
                            </span>
                        </div>

                        <!-- Panel Evaluasi Penimbangan 2 Bulan: Komparasi Bersebelahan & Jelas -->
                        <div class="mt-4 p-3.5 rounded-xl bg-gradient-to-r from-rose-50/70 via-[#FFF9F9] to-rose-50/70 border border-rose-200/90 space-y-3">
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="bg-white p-2.5 rounded-xl border border-rose-200 text-center shadow-2xs">
                                    <span class="text-[10px] text-[#64748B] block font-semibold uppercase tracking-wider">1. Bulan Lalu</span>
                                    <div class="font-black text-rose-950 mt-1 text-sm sm:text-base">
                                        {{ number_format((float) $b->evaluasi_sebelumnya['bb_sekarang'], 2, ',', '.') }} <span class="text-xs font-bold text-[#64748B]">kg</span>
                                    </div>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-black {{ (float) $b->evaluasi_sebelumnya['delta_bb'] < 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ((float) $b->evaluasi_sebelumnya['delta_bb'] >= 0 ? '+' : '') . number_format((float) $b->evaluasi_sebelumnya['delta_bb'], 2, ',', '.') }} kg
                                    </span>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border-2 border-rose-300 text-center shadow-2xs">
                                    <span class="text-[10px] text-rose-800 block font-black uppercase tracking-wider">2. Bulan Ini</span>
                                    <div class="font-black text-rose-950 mt-1 text-sm sm:text-base">
                                        {{ number_format((float) $b->evaluasi_terkini['bb_sekarang'], 2, ',', '.') }} <span class="text-xs font-bold text-[#64748B]">kg</span>
                                    </div>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-black {{ (float) $b->evaluasi_terkini['delta_bb'] < 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ((float) $b->evaluasi_terkini['delta_bb'] >= 0 ? '+' : '') . number_format((float) $b->evaluasi_terkini['delta_bb'], 2, ',', '.') }} kg
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1 border-t border-rose-200/70">
                                <span class="text-[11px] text-[#475569] font-medium">Standar KBM Minimal Target:</span>
                                <span class="font-black text-rose-900 bg-rose-100 px-2.5 py-0.5 rounded-md text-xs">
                                    +{{ number_format((float) $b->evaluasi_terkini['kbm_kg'], 2, ',', '.') }} kg / bln
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer: Status Tindakan & Tombol Akses KMS -->
                    <div class="pt-3 border-t border-rose-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5 text-xs text-rose-800 font-semibold">
                            <span>🩺</span>
                            <span>Rekomendasi: Rujuk ke Bidan/Puskesmas & Pemberian PMT</span>
                        </div>
                        <a href="{{ route('balita.show', $b->id) }}" 
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition shadow-xs flex-shrink-0">
                            <span>Buka Buku KMS Balita</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Alert Banner: Balita yang Memerlukan Perhatian Khusus -->
    @if(isset($balitaPerhatianKhusus) && $balitaPerhatianKhusus->isNotEmpty())
    <div class="bg-gradient-to-br from-[#FFFDF5] via-white to-[#FFFBF0] rounded-3xl p-6 sm:p-7 border-2 border-amber-300 shadow-xs space-y-5">
        <!-- Header Banner: Bersih & Menarik -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-amber-200/80">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-extrabold text-base sm:text-lg text-amber-950">Radar Waspada: Balita Butuh Perhatian Khusus</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-500 text-white tracking-wide shadow-2xs">
                            Pantauan Klinis
                        </span>
                    </div>
                    <p class="text-xs text-[#475569] mt-1 leading-relaxed">
                        Ditemukan balita dengan indikasi <strong>stunting (pendek/sangat pendek)</strong> atau <strong>masalah gizi</strong> pada penimbangan terakhir.
                    </p>
                </div>
            </div>
            <span class="px-3.5 py-1.5 rounded-xl text-xs font-black bg-amber-100 text-amber-900 border border-amber-300 self-start sm:self-auto flex-shrink-0 shadow-2xs whitespace-nowrap">
                {{ $balitaPerhatianKhusus->count() }} Balita Dipantau
            </span>
        </div>

        <!-- Grid Kartu Waspada: Tinggi Seragam, Rapi & Informatif -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($balitaPerhatianKhusus as $p)
                <div class="p-4 rounded-2xl bg-white border-2 border-amber-200/80 hover:border-amber-400 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-3.5">
                    <div>
                        <!-- Header Kartu: Balita & Usia -->
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-amber-100 border border-amber-200 overflow-hidden flex items-center justify-center flex-shrink-0 shadow-2xs">
                                    @if($p->balita?->foto_url)
                                        <img src="{{ $p->balita->foto_url }}" alt="{{ $p->balita->nama_lengkap }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-black text-amber-800 text-xs">{{ strtoupper(substr($p->balita?->nama_lengkap ?? 'B', 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('balita.show', $p->balita_id) }}" class="font-bold text-sm text-[#0F2418] hover:text-[#166534] block truncate" title="{{ $p->balita?->nama_lengkap }}">
                                        {{ $p->balita?->nama_lengkap }}
                                    </a>
                                    <span class="text-[11px] text-[#64748B] block mt-0.5">
                                        Usia {{ $p->usia_bulan }} bulan • {{ $p->tanggal_pemeriksaan->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Badge Indikator Klinis Terstruktur -->
                        <div class="mt-3 space-y-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if(in_array($p->status_tb_u, ['sangat_pendek', 'pendek']))
                                    <span class="inline-flex items-center gap-1 text-[11px] font-black px-2.5 py-1 rounded-lg {{ $p->status_tb_u === 'sangat_pendek' ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                                        <span>{{ $p->status_tb_u === 'sangat_pendek' ? '🔴' : '🟡' }}</span>
                                        <span>{{ $p->status_tb_u === 'sangat_pendek' ? 'Sangat Pendek (Stunting Berat)' : 'Pendek (Stunting)' }}</span>
                                    </span>
                                @endif

                                @if(in_array($p->status_bb_tb, ['gizi_buruk', 'gizi_kurang']))
                                    <span class="inline-flex items-center gap-1 text-[11px] font-black px-2.5 py-1 rounded-lg bg-orange-100 text-orange-900 border border-orange-300">
                                        <span>⚠️</span>
                                        <span>{{ $p->status_bb_tb_label }}</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Antropometri Strip -->
                            <div class="flex items-center justify-between text-xs bg-[#F8FAF8] px-3 py-1.5 rounded-xl border border-slate-200/80 text-[#334155] font-semibold">
                                <span>⚖️ BB: <strong>{{ number_format($p->berat_badan, 2, ',', '.') }} kg</strong></span>
                                <span>📏 TB: <strong>{{ number_format($p->tinggi_badan, 1, ',', '.') }} cm</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tombol Aksi -->
                    <div class="pt-2.5 border-t border-amber-100">
                        <a href="{{ route('balita.show', $p->balita_id) }}" 
                           class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#163323] hover:text-white hover:border-[#163323] transition shadow-2xs">
                            <span>Pantau Tumbuh Kembang</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Main Workspace Grid: Tabel Pemeriksaan & Jadwal / Sweeping -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left Column: Tabel Pemeriksaan Antropometri Terbaru (8 Kolom) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs space-y-4">
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3.5 pb-4 border-b border-[#F1F5F9]">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#163323] flex-shrink-0"></span>
                        <h3 class="font-extrabold text-base text-[#0F2418] whitespace-nowrap">Riwayat Penimbangan Terbaru</h3>
                        <span class="px-2 py-0.5 rounded-md bg-[#EDFBD3] text-[#163323] text-[10px] font-bold border border-[#163323]/20 whitespace-nowrap">Meja 2 & 3</span>
                    </div>
                    <p class="text-xs text-[#64748B] mt-0.5">Hasil pengukuran antropometri berat & tinggi badan balita</p>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap sm:flex-nowrap">
                    <!-- Tab Filter: Semua vs Pemeriksaan Saya -->
                    <div class="inline-flex p-1 bg-[#F1F5F9] rounded-xl border border-[#CBD5E1]/60 text-xs shadow-2xs whitespace-nowrap">
                        <a href="{{ route('dashboard') }}" 
                           class="px-3 py-1.5 rounded-lg font-bold transition {{ ($filterKader ?? 'semua') !== 'saya' ? 'bg-white text-[#0F2418] shadow-xs' : 'text-[#64748B] hover:text-[#0F2418]' }}">
                            Semua Tim ({{ $ditimbangBulanIni ?? 0 }})
                        </a>
                        <a href="{{ route('dashboard', ['filter_kader' => 'saya']) }}" 
                           class="px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1.5 {{ ($filterKader ?? 'semua') === 'saya' ? 'bg-[#163323] text-white shadow-xs' : 'text-[#64748B] hover:text-[#0F2418]' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ ($filterKader ?? 'semua') === 'saya' ? 'bg-[#BAF817]' : 'bg-[#163323]' }}"></span>
                            <span>Pemeriksaan Saya ({{ $ditimbangOlehSayaBulanIni ?? 0 }})</span>
                        </a>
                    </div>

                    <!-- Tombol Catat Baru -->
                    <a href="{{ route('pemeriksaan.create') }}" 
                       class="px-3.5 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs flex items-center gap-1.5 whitespace-nowrap flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Catat Baru</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAF8] text-[#475569] uppercase text-[10px] tracking-wider">
                            <th class="py-3 px-3 min-w-[180px] rounded-l-xl">Nama Balita</th>
                            <th class="py-3 px-2 whitespace-nowrap">Tgl / Usia</th>
                            <th class="py-3 px-2 whitespace-nowrap">BB (kg)</th>
                            <th class="py-3 px-2 whitespace-nowrap">TB (cm)</th>
                            <th class="py-3 px-2 whitespace-nowrap min-w-[125px]">TB/U (Stunting)</th>
                            <th class="py-3 px-2 whitespace-nowrap min-w-[125px]">Status Gizi</th>
                            <th class="py-3 px-2 whitespace-nowrap min-w-[140px]">Petugas Pemeriksa</th>
                            <th class="py-3 px-3 text-right whitespace-nowrap rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse($pemeriksaanTerbaru as $item)
                        <tr class="hover:bg-[#F8FAF8] transition group">
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-3">
                                    @if($item->balita?->foto_url)
                                        <img src="{{ $item->balita->foto_url }}" alt="{{ $item->balita->nama_lengkap }}" class="w-9 h-9 rounded-xl object-cover border border-[#163323]/20 flex-shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-xl {{ $item->balita?->jenis_kelamin === 'L' ? 'bg-[#EDFBD3] text-[#0F2418]' : 'bg-[#FEF2F2] text-[#C2410C]' }} font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            {{ strtoupper(substr($item->balita?->nama_lengkap ?? 'B', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('balita.show', $item->balita_id) }}" class="font-bold text-[#0F2418] group-hover:text-[#166534] block truncate">
                                            {{ $item->balita?->nama_lengkap }}
                                        </a>
                                        <span class="text-[11px] text-[#64748B] block truncate">
                                            {{ $item->balita?->posyandu?->nama_posyandu ?? 'Posyandu' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-2 text-[#334155]">
                                <span class="block font-medium">{{ $item->tanggal_pemeriksaan->format('d/m/Y') }}</span>
                                <span class="text-[10px] text-[#64748B]">{{ $item->usia_bulan }} bulan</span>
                            </td>
                            <td class="py-3.5 px-2 whitespace-nowrap">
                                <div class="inline-flex items-baseline gap-1">
                                    <span class="font-semibold text-[13px] text-[#0F2418] tabular-nums tracking-tight">
                                        {{ number_format($item->berat_badan, 2, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] font-medium text-[#64748B]">kg</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-2 whitespace-nowrap">
                                <div class="inline-flex items-baseline gap-1">
                                    <span class="font-semibold text-[13px] text-[#0F2418] tabular-nums tracking-tight">
                                        {{ number_format($item->tinggi_badan, 1, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] font-medium text-[#64748B]">cm</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-2 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-2xs
                                    {{ in_array($item->status_tb_u, ['pendek', 'sangat_pendek']) ? 'bg-[#FEE2E2] border border-[#F87171] text-[#991B1B]' : 'bg-[#EDFBD3] border border-[#A6E210] text-[#0F2418]' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ in_array($item->status_tb_u, ['pendek', 'sangat_pendek']) ? 'bg-[#DC2626]' : 'bg-[#16A34A]' }}"></span>
                                    <span>{{ $item->status_tb_u_ringkas }}</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-2 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-2xs
                                    {{ $item->status_bb_tb === 'gizi_baik' ? 'bg-[#EDFBD3] border border-[#A6E210] text-[#0F2418]' : 'bg-[#FEF2F2] border border-[#FCA5A5] text-[#991B1B]' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->status_bb_tb === 'gizi_baik' ? 'bg-[#16A34A]' : 'bg-[#DC2626]' }}"></span>
                                    <span>{{ $item->status_bb_tb_ringkas }}</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-2 whitespace-nowrap">
                                @if($item->kader_id === auth()->id())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#163323] border border-[#163323]/25 shadow-2xs" title="Pemeriksaan dicatat oleh Anda">
                                        <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $item->kader?->name ?? 'Anda' }} (Anda)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#F1F5F9] text-[#475569] border border-[#CBD5E1]" title="Pemeriksaan dicatat oleh rekan kader">
                                        <svg class="w-3 h-3 text-[#64748B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>{{ $item->kader?->name ?? 'Kader Rekan' }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                <a href="{{ route('balita.show', $item->balita_id) }}" 
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-[#CBD5E1] text-[11px] font-bold text-[#166534] hover:bg-[#163323] hover:text-white transition shadow-2xs">
                                    <span>KMS</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-[#64748B]">
                                @if(($filterKader ?? 'semua') === 'saya')
                                    Belum ada catatan penimbangan yang Anda periksa secara pribadi. Silakan klik tombol <strong>+ Catat Baru</strong> untuk mengisi hasil ukur balita.
                                @else
                                    Belum ada catatan penimbangan. Klik tombol <strong>+ Catat Baru</strong> untuk mengisi hasil ukur balita.
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Tabel: Info Jumlah & Tautan Cepat -->
            <div class="pt-3.5 border-t border-[#F1F5F9] flex flex-wrap items-center justify-between gap-2 text-xs text-[#64748B]">
                <span class="font-medium">Menampilkan <strong>{{ $pemeriksaanTerbaru->count() }}</strong> penimbangan terbaru di wilayah</span>
                <a href="{{ route('pemeriksaan.laporan_bulanan') }}" class="font-bold text-[#163323] hover:text-[#166534] inline-flex items-center gap-1 transition">
                    <span>Lihat Rekap Lengkap & Cetak PDF</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Right Column: Sweeping Balita & Jadwal Posyandu (4 Kolom) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Jadwal Posyandu Aktif / Agenda -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#F1F5F9]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                            <h3 class="font-extrabold text-sm text-[#0F2418]">Jadwal Posyandu</h3>
                        </div>
                        <p class="text-[11px] text-[#64748B] mt-0.5">Agenda pelayanan di wilayah</p>
                    </div>
                    <a href="{{ route('jadwal.create') }}" class="px-2.5 py-1 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-xs font-bold text-[#0F2418] hover:bg-[#163323] hover:text-white transition shadow-2xs">
                        + Buat
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($jadwalAktif as $j)
                    @php
                        $isUpcoming = $j->tanggal_pelaksanaan->isToday() || $j->tanggal_pelaksanaan->isFuture();
                        $diffDays = $isUpcoming ? (int) \Carbon\Carbon::today()->diffInDays($j->tanggal_pelaksanaan->startOfDay(), false) : null;
                    @endphp
                    <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] hover:border-[#163323]/30 transition shadow-2xs">
                        <div class="flex items-center justify-between gap-1 mb-2 flex-wrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-[#163323] text-white text-[10px] font-bold uppercase">
                                {{ $j->tanggal_pelaksanaan->translatedFormat('d M Y') }}
                            </span>
                            @if($diffDays === 0)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#BAF817] text-[#163323] text-[10px] font-black animate-pulse">
                                    ⚡ HARI INI
                                </span>
                            @elseif($diffDays === 1)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#EDFBD3] text-[#0F2418] text-[10px] font-black">
                                    ⏰ BESOK
                                </span>
                            @elseif($diffDays > 1)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#EDFBD3] text-[#0F2418] text-[10px] font-bold">
                                    ⏳ {{ $diffDays }} Hari Lagi
                                </span>
                            @endif
                        </div>
                        <h4 class="font-bold text-xs text-[#0F2418] mb-0.5">{{ $j->tema_kegiatan }}</h4>
                        <p class="text-[11px] text-[#64748B]">{{ $j->posyandu?->nama_posyandu }} ({{ $j->lokasi ?? $j->posyandu?->alamat ?? 'Balai Posyandu' }})</p>
                        <p class="text-[10px] text-slate-500 mt-1">
                            ⏰ Pukul {{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }} WIB
                        </p>
                        
                        <div class="mt-3 pt-2.5 border-t border-[#E2E8F0] flex items-center justify-between text-xs">
                            <span class="text-[11px] text-[#64748B]">{{ $j->kunjungan_posyandu_count ?? 0 }} Balita Hadir</span>
                            <a href="{{ route('jadwal.show', $j) }}" class="font-bold text-[#166534] hover:text-[#0F2418] transition flex items-center gap-1">
                                <span>Meja Presensi</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-6 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] text-center space-y-2">
                        <p class="text-xs text-[#64748B]">Belum ada agenda jadwal posyandu terdaftar.</p>
                        <a href="{{ route('jadwal.create') }}" class="inline-block text-xs font-bold text-[#166534] hover:text-[#0F2418]">
                            + Buat Jadwal Baru Sekarang
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Sweeping: Balita yang Belum Ditimbang Bulan Ini -->
            @if(isset($balitaBelumDitimbang) && $balitaBelumDitimbang->isNotEmpty())
            <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-[#F1F5F9]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0 border border-amber-200">
                            <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-extrabold text-sm text-[#0F2418]">Daftar Sweeping Balita</h3>
                            <p class="text-[11px] text-[#64748B] mt-0.5">Kunjungan rumah balita belum hadir</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-900 border border-amber-200">
                        {{ $belumDitimbangCount ?? $balitaBelumDitimbang->count() }} Balita
                    </span>
                </div>

                <div class="space-y-2.5">
                    @foreach($balitaBelumDitimbang as $b)
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] flex items-center justify-between text-xs shadow-2xs">
                        <div>
                            <a href="{{ route('balita.show', $b->id) }}" class="font-bold text-[#0F2418] hover:text-[#166534] block">
                                {{ $b->nama_lengkap }}
                            </a>
                            <span class="text-[10px] text-[#64748B]">
                                {{ $b->jenis_kelamin_label }} • Usia {{ $b->usia_formatted }}
                            </span>
                        </div>
                        <a href="{{ route('pemeriksaan.create', ['balita_id' => $b->id]) }}" 
                           class="px-3 py-1.5 rounded-xl bg-[#163323] text-white text-[11px] font-bold hover:bg-[#102419] transition shadow-2xs">
                            + Timbang
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

    </div>

</div>
@endsection