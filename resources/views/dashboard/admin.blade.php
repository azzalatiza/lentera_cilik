{{-- Tampilan Dashboard Admin | Query statistik agregat seluruh posyandu & log aktivitas dari DashboardController::adminDashboard() --}}
@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('header_title', 'Ringkasan Eksekutif Posyandu')
@section('header_subtitle', 'Monitoring agregat tumbuh kembang balita dan status gizi seluruh posyandu binaan.')

@section('topbar_actions')
<a href="{{ route('pemeriksaan.laporan_bulanan') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs whitespace-nowrap">
    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <span>Laporan Bulanan Posyandu (PDF)</span>
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- 4 Key Executive Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Unit Posyandu -->
        <a href="{{ route('posyandu.index') }}" class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between block">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Unit Posyandu
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg group-hover:bg-[#163323] group-hover:text-[#BAF817] group-hover:scale-105 transition-all duration-200 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ number_format($totalPosyandu) }}
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span class="font-medium">Titik posyandu aktif</span>
                <span class="font-bold text-[#166534] group-hover:translate-x-1 transition duration-150 flex items-center gap-1">
                    <span>Kelola</span>
                    <span>&rarr;</span>
                </span>
            </div>
        </a>

        <!-- Card 2: Kader Bertugas -->
        <a href="{{ route('users.index', ['role' => 'kader']) }}" class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between block">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Kader Bertugas
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg group-hover:bg-[#163323] group-hover:text-[#BAF817] group-hover:scale-105 transition-all duration-200 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ number_format($totalKader) }}
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span class="font-medium">Petugas aktif di lapangan</span>
                <span class="font-bold text-[#166534] group-hover:translate-x-1 transition duration-150 flex items-center gap-1">
                    <span>Detail</span>
                    <span>&rarr;</span>
                </span>
            </div>
        </a>

        <!-- Card 3: Total Balita -->
        <a href="{{ route('balita.index') }}" class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between block">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Total Balita
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg group-hover:bg-[#163323] group-hover:text-[#BAF817] group-hover:scale-105 transition-all duration-200 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ number_format($totalBalita) }}
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span class="font-medium">Terdaftar dalam binaan</span>
                <span class="font-bold text-[#166534] group-hover:translate-x-1 transition duration-150 flex items-center gap-1">
                    <span>Lihat Data</span>
                    <span>&rarr;</span>
                </span>
            </div>
        </a>

        <!-- Card 4: Pemeriksaan Bulan Ini -->
        <a href="{{ route('pemeriksaan.export') }}" class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between block">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Penimbangan Baru
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg group-hover:bg-[#163323] group-hover:text-[#BAF817] group-hover:scale-105 transition-all duration-200 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ number_format($totalPemeriksaanBulanIni) }}
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span class="font-medium">Catatan bulan berjalan</span>
                <span class="font-bold text-[#166534] group-hover:translate-x-1 transition duration-150 flex items-center gap-1">
                    <span>Unduh CSV</span>
                    <span>&rarr;</span>
                </span>
            </div>
        </a>
    </div>

    <!-- Health Indicators Breakdown: Stunting (TB/U) & Status Gizi (BB/TB) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- 1. Indikator Stunting (TB/U) -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-[#F1F5F9]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A]"></span>
                            <h3 class="font-extrabold text-base text-[#0F2418]">Indikator Stunting (TB/U)</h3>
                        </div>
                        <p class="text-xs text-[#64748B] mt-1">Distribusi tinggi/panjang badan balita berdasarkan standar pertumbuhan WHO</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#EDFBD3] text-[#163323] text-[11px] font-bold border border-[#163323]/15 flex-shrink-0">
                        Standar WHO
                    </span>
                </div>

                <div class="space-y-4">
                    <!-- Normal -->
                    @php
                        $pctNormal = $totalBalita > 0 ? round(($stuntingSummary['normal'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#1E293B] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                                <span>Tinggi Normal</span>
                            </span>
                            <span class="font-extrabold text-[#0F2418]">
                                {{ $stuntingSummary['normal'] }} anak <span class="text-[#64748B] font-semibold text-[11px]">({{ $pctNormal }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#16A34A] to-[#22C55E] h-full rounded-full transition-all duration-500" style="width: {{ $pctNormal }}%"></div>
                        </div>
                    </div>

                    <!-- Tinggi -->
                    @php
                        $pctTinggi = $totalBalita > 0 ? round(($stuntingSummary['tinggi'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#1E293B] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#0284C7]"></span>
                                <span>Tinggi</span>
                            </span>
                            <span class="font-extrabold text-[#0F2418]">
                                {{ $stuntingSummary['tinggi'] }} anak <span class="text-[#64748B] font-semibold text-[11px]">({{ $pctTinggi }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#0284C7] to-[#38BDF8] h-full rounded-full transition-all duration-500" style="width: {{ $pctTinggi }}%"></div>
                        </div>
                    </div>

                    <!-- Pendek (Stunted) -->
                    @php
                        $pctPendek = $totalBalita > 0 ? round(($stuntingSummary['pendek'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#D97706] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#D97706]"></span>
                                <span>Pendek (Stunted)</span>
                            </span>
                            <span class="font-extrabold text-[#D97706]">
                                {{ $stuntingSummary['pendek'] }} anak <span class="font-semibold text-[11px]">({{ $pctPendek }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#D97706] to-[#F59E0B] h-full rounded-full transition-all duration-500" style="width: {{ $pctPendek }}%"></div>
                        </div>
                    </div>

                    <!-- Sangat Pendek (Severely Stunted) -->
                    @php
                        $pctSangatPendek = $totalBalita > 0 ? round(($stuntingSummary['sangat_pendek'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#DC2626] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                                <span>Sangat Pendek (Severely Stunted)</span>
                            </span>
                            <span class="font-extrabold text-[#DC2626]">
                                {{ $stuntingSummary['sangat_pendek'] }} anak <span class="font-semibold text-[11px]">({{ $pctSangatPendek }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#DC2626] to-[#EF4444] h-full rounded-full transition-all duration-500" style="width: {{ $pctSangatPendek }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Ringkasan Stunting -->
            @php
                $totalKasusStunting = $stuntingSummary['pendek'] + $stuntingSummary['sangat_pendek'];
                $prevalensiStunting = $totalBalita > 0 ? round(($totalKasusStunting / $totalBalita) * 100, 1) : 0;
            @endphp
            <div class="mt-6 pt-4 border-t border-[#F1F5F9] flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-[#64748B]">Total Terindikasi Stunting: <strong class="text-[#D97706]">{{ $totalKasusStunting }} Anak</strong></span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $prevalensiStunting <= 14 ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FEF2F2] text-[#DC2626]' }}">
                    Prevalensi: {{ $prevalensiStunting }}% {{ $prevalensiStunting <= 14 ? '(Target Nasional < 14% Tercapai)' : '(Perlu Intervensi PMT)' }}
                </span>
            </div>
        </div>

        <!-- 2. Indikator Status Gizi (BB/TB) -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-[#F1F5F9]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#0284C7]"></span>
                            <h3 class="font-extrabold text-base text-[#0F2418]">Indikator Status Gizi (BB/TB)</h3>
                        </div>
                        <p class="text-xs text-[#64748B] mt-1">Pemantauan kasus gizi buruk, kurus (wasting), dan kelebihan nutrisi</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#EDFBD3] text-[#163323] text-[11px] font-bold border border-[#163323]/15 flex-shrink-0">
                        Kemenkes RI
                    </span>
                </div>

                <div class="space-y-4">
                    <!-- Gizi Baik (Normal) -->
                    @php
                        $pctGiziBaik = $totalBalita > 0 ? round(($wastingSummary['gizi_baik'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#1E293B] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                                <span>Gizi Baik (Normal)</span>
                            </span>
                            <span class="font-extrabold text-[#0F2418]">
                                {{ $wastingSummary['gizi_baik'] }} anak <span class="text-[#64748B] font-semibold text-[11px]">({{ $pctGiziBaik }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#16A34A] to-[#22C55E] h-full rounded-full transition-all duration-500" style="width: {{ $pctGiziBaik }}%"></div>
                        </div>
                    </div>

                    <!-- Berisiko Gizi Lebih -->
                    @php
                        $pctRisikoLebih = $totalBalita > 0 ? round(($wastingSummary['berisiko_gizi_lebih'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#1E293B] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#EAB308]"></span>
                                <span>Berisiko Gizi Lebih</span>
                            </span>
                            <span class="font-extrabold text-[#0F2418]">
                                {{ $wastingSummary['berisiko_gizi_lebih'] }} anak <span class="text-[#64748B] font-semibold text-[11px]">({{ $pctRisikoLebih }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#EAB308] to-[#FACC15] h-full rounded-full transition-all duration-500" style="width: {{ $pctRisikoLebih }}%"></div>
                        </div>
                    </div>

                    <!-- Gizi Kurang (Wasted) -->
                    @php
                        $pctGiziKurang = $totalBalita > 0 ? round(($wastingSummary['gizi_kurang'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#EA580C] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#EA580C]"></span>
                                <span>Gizi Kurang (Wasted)</span>
                            </span>
                            <span class="font-extrabold text-[#EA580C]">
                                {{ $wastingSummary['gizi_kurang'] }} anak <span class="font-semibold text-[11px]">({{ $pctGiziKurang }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#EA580C] to-[#FB923C] h-full rounded-full transition-all duration-500" style="width: {{ $pctGiziKurang }}%"></div>
                        </div>
                    </div>

                    <!-- Gizi Buruk (Severely Wasted) -->
                    @php
                        $pctGiziBuruk = $totalBalita > 0 ? round(($wastingSummary['gizi_buruk'] / $totalBalita) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-bold text-[#DC2626] flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                                <span>Gizi Buruk (Severely Wasted)</span>
                            </span>
                            <span class="font-extrabold text-[#DC2626]">
                                {{ $wastingSummary['gizi_buruk'] }} anak <span class="font-semibold text-[11px]">({{ $pctGiziBuruk }}%)</span>
                            </span>
                        </div>
                        <div class="w-full bg-[#F1F5F9] border border-[#E2E8F0] h-3.5 rounded-full overflow-hidden p-0.5 shadow-inner">
                            <div class="bg-gradient-to-r from-[#DC2626] to-[#EF4444] h-full rounded-full transition-all duration-500" style="width: {{ $pctGiziBuruk }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Ringkasan Gizi -->
            @php
                $totalKasusWasting = $wastingSummary['gizi_kurang'] + $wastingSummary['gizi_buruk'];
            @endphp
            <div class="mt-6 pt-4 border-t border-[#F1F5F9] flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-[#64748B]">Kasus Wasting (Kurus): <strong class="{{ $totalKasusWasting > 0 ? 'text-[#DC2626]' : 'text-[#16A34A]' }}">{{ $totalKasusWasting }} Anak</strong></span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $totalKasusWasting === 0 ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FEF2F2] text-[#DC2626]' }}">
                    {{ $totalKasusWasting === 0 ? 'Kondisi Aman: Bebas Gizi Buruk' : 'Wajib PMT Pemulihan Pangan Lokal' }}
                </span>
            </div>
        </div>

    </div>

    <!-- Live Activity Log & Upcoming Schedules (Grid 2:1) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Activity Log -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#F1F5F9]">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                        <h3 class="font-extrabold text-base text-[#0F2418]">Log Aktivitas Sistem Terkini</h3>
                    </div>
                    <a href="{{ route('activity_logs.index') }}" class="text-xs font-bold text-[#166534] hover:text-[#0F2418] transition flex items-center gap-1">
                        <span>Lihat Semua Log</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentActivities as $log)
                        <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] hover:border-[#163323]/30 transition duration-150 flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] font-bold text-xs flex items-center justify-center flex-shrink-0 border border-[#163323]/15">
                                {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-[#1E293B] font-medium leading-relaxed">{{ $log->description }}</p>
                                <div class="flex items-center gap-2 mt-1 text-[11px] text-[#64748B]">
                                    <span class="font-bold text-[#0F2418]">{{ $log->user?->name ?? 'Sistem' }}</span>
                                    <span>•</span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $log->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-[#64748B]">
                            Belum ada aktivitas tercatat di sistem.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Upcoming Schedules -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#F1F5F9]">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                        <h3 class="font-extrabold text-base text-[#0F2418]">Jadwal Posyandu</h3>
                    </div>
                    <a href="{{ route('jadwal.index') }}" class="text-xs font-bold text-[#166534] hover:text-[#0F2418] transition flex items-center gap-1">
                        <span>Semua</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($jadwalMendatang as $j)
                        <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] hover:border-[#163323]/30 transition duration-150 flex items-start gap-3">
                            <!-- Mini Calendar Tile -->
                            <div class="w-12 rounded-xl overflow-hidden text-center flex-shrink-0 border border-[#163323]/20 shadow-2xs">
                                <div class="bg-[#163323] text-white text-[9px] font-bold uppercase py-0.5">
                                    {{ $j->tanggal_pelaksanaan->translatedFormat('M') }}
                                </div>
                                <div class="bg-white text-[#0F2418] text-base font-black py-1">
                                    {{ $j->tanggal_pelaksanaan->translatedFormat('d') }}
                                </div>
                            </div>

                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-xs text-[#0F2418] truncate">{{ $j->tema_kegiatan }}</h4>
                                <p class="text-[11px] text-[#64748B] truncate mt-0.5">{{ $j->posyandu?->nama_posyandu }}</p>
                                <div class="mt-1.5 flex items-center gap-1 text-[10px] text-[#64748B] font-medium">
                                    <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-[#64748B]">
                            Belum ada agenda jadwal posyandu mendatang.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Dedicated Kader Posyandu Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-[#F1F5F9]">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                    <h3 class="font-extrabold text-base text-[#0F2418]">Tenaga Kader Posyandu yang Bertugas</h3>
                </div>
                <p class="text-xs text-[#64748B] mt-0.5">Petugas kesehatan aktif penanggung jawab penimbangan antropometri dan penyuluhan gizi</p>
            </div>
            <a href="{{ route('users.index', ['role' => 'kader']) }}" class="px-4 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#163323] hover:text-white hover:border-[#163323] transition shadow-2xs self-start sm:self-auto flex items-center gap-1.5">
                <span>Kelola Seluruh Kader ({{ $totalKader }})</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($kaderList as $kader)
                <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] flex items-center justify-between gap-3 hover:border-[#163323]/30 transition group">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#163323] text-[#BAF817] font-extrabold text-sm flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition border border-[#163323]">
                            {{ strtoupper(substr($kader->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-xs text-[#0F2418] truncate">{{ $kader->name }}</h4>
                            <p class="text-[11px] text-[#64748B] truncate">{{ $kader->email }}</p>
                            @if($kader->posyandu)
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-[#0F2418] bg-white px-2 py-0.5 rounded-md border border-[#E2E8F0]">
                                        <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        {{ $kader->posyandu->nama_posyandu }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#DCFCE7] text-[#15803D] flex-shrink-0">
                        Aktif
                    </span>
                </div>
            @empty
                <p class="text-xs text-[#64748B] py-6 text-center col-span-3">Belum ada kader terdaftar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection