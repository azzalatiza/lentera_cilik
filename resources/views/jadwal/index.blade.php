{{-- Tampilan Daftar Jadwal Posyandu | Data & filter query diambil dari JadwalController::index() --}}
@extends('layouts.app')

@section('title', 'Jadwal Kegiatan Posyandu')
@section('header_title', 'Agenda & Jadwal Posyandu')
@section('header_subtitle', auth()->user()->isOrangTua() ? 'Jadwal penimbangan bulanan dan imunisasi ananda di Posyandu binaan.' : 'Jadwal pelaksanaan penimbangan, imunisasi, dan penyuluhan kesehatan balita.')

@section('topbar_actions')
@if(auth()->user()->isAdmin() || auth()->user()->isKader())
<a href="{{ route('jadwal.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs">
    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    <span>+ Buat Jadwal Baru</span>
</a>
@endif
@endsection

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418]">Jadwal Posyandu</span>
    </nav>

    @if(auth()->user()->isOrangTua())
    <!-- Parent Reminder Banner -->
    <div class="bg-white rounded-3xl p-5 border-2 border-[#163323]/25 border-l-4 border-l-[#BAF817] shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-[#EDFBD3] text-[#0F2418] flex items-center justify-center text-lg flex-shrink-0 font-bold">
                🗓️
            </div>
            <div>
                <h3 class="font-bold text-sm text-[#0F2418]">Informasi Kehadiran Posyandu untuk Bunda & Ayah</h3>
                <p class="text-xs text-[#475569] mt-0.5">
                    Harap membawa <strong>Buku KIA fisik</strong> dan <strong>Kartu Keluarga</strong> saat menghadiri penimbangan bulanan si kecil di Posyandu.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold hover:bg-gray-100 transition">
                &larr; Beranda Pantauan
            </a>
        </div>
    </div>
    @endif

    <!-- Filter Tabs & Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <!-- Tabs Navigasi Status Agenda -->
        <div class="inline-flex p-1 bg-[#F1F5F2] rounded-2xl border border-[#163323]/15 self-start shadow-2xs">
            <a href="{{ route('jadwal.index', array_merge(request()->query(), ['tab' => 'mendatang'])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $statusTab === 'mendatang' ? 'bg-[#163323] text-[#BAF817] shadow-xs' : 'text-[#475569] hover:text-[#0F2418]' }}">
                <span>🗓️</span>
                <span>Agenda Mendatang</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $statusTab === 'mendatang' ? 'bg-[#BAF817] text-[#163323]' : 'bg-[#E2EBE5] text-[#334155]' }}">
                    {{ $totalMendatang }}
                </span>
            </a>

            <a href="{{ route('jadwal.index', array_merge(request()->query(), ['tab' => 'selesai'])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $statusTab === 'selesai' ? 'bg-[#163323] text-[#BAF817] shadow-xs' : 'text-[#475569] hover:text-[#0F2418]' }}">
                <span>📁</span>
                <span>Riwayat Selesai</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $statusTab === 'selesai' ? 'bg-[#BAF817] text-[#163323]' : 'bg-[#E2EBE5] text-[#334155]' }}">
                    {{ $totalSelesai }}
                </span>
            </a>

            <a href="{{ route('jadwal.index', array_merge(request()->query(), ['tab' => 'semua'])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $statusTab === 'semua' ? 'bg-[#163323] text-[#BAF817] shadow-xs' : 'text-[#475569] hover:text-[#0F2418]' }}">
                <span>Semua</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $statusTab === 'semua' ? 'bg-[#BAF817] text-[#163323]' : 'bg-[#E2EBE5] text-[#334155]' }}">
                    {{ $totalSemua }}
                </span>
            </a>
        </div>

        @if(auth()->user()->isAdmin())
        <!-- Filter Unit Posyandu untuk Administrator -->
        <form method="GET" action="{{ route('jadwal.index') }}" class="flex items-center gap-2 self-start sm:self-auto">
            <input type="hidden" name="tab" value="{{ $statusTab }}">
            <select name="posyandu_id" onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#163323] shadow-2xs">
                <option value="">-- Semua Unit Posyandu --</option>
                @foreach($posyanduList as $pos)
                    <option value="{{ $pos->id }}" {{ request('posyandu_id') == $pos->id ? 'selected' : '' }}>
                        {{ $pos->nama_posyandu }}
                    </option>
                @endforeach
            </select>
        </form>
        @endif
    </div>

    <!-- Jadwal Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jadwals as $j)
            @php
                $isUpcoming = $j->tanggal_pelaksanaan->isToday() || $j->tanggal_pelaksanaan->isFuture();
                $diffDays = $isUpcoming ? (int) \Carbon\Carbon::today()->diffInDays($j->tanggal_pelaksanaan->startOfDay(), false) : null;
                $effectiveStatus = $j->status_efektif;
            @endphp
            <div class="bg-white rounded-3xl p-6 border-2 {{ $effectiveStatus === 'selesai' ? 'border-[#CBD5E1] border-t-4 border-t-[#94A3B8]' : 'border-[#163323]/25 border-t-4 border-t-[#163323]' }} hover:border-[#163323] shadow-xs flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-1">
                        <div class="flex items-center gap-1.5">
                            @if($effectiveStatus === 'selesai')
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#F1F5F2] text-[#475569] border border-[#CBD5E1]">
                                    ✓ Selesai
                                </span>
                            @elseif($effectiveStatus === 'dibatalkan')
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#FEF2F2] text-[#DC2626] border border-[#DC2626]/30">
                                    Dibatalkan
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/15">
                                    Terjadwal
                                </span>
                            @endif

                            @if($effectiveStatus !== 'selesai' && $effectiveStatus !== 'dibatalkan')
                                @if($diffDays === 0)
                                    <span class="px-2 py-0.5 rounded-full bg-[#BAF817] text-[#163323] text-[10px] font-black animate-pulse">
                                        ⚡ HARI INI
                                    </span>
                                @elseif($diffDays === 1)
                                    <span class="px-2 py-0.5 rounded-full bg-[#EDFBD3] text-[#0F2418] text-[10px] font-extrabold">
                                        ⏰ BESOK
                                    </span>
                                @elseif($diffDays > 1)
                                    <span class="px-2 py-0.5 rounded-full bg-[#EDFBD3] text-[#0F2418] text-[10px] font-bold">
                                        ⏳ {{ $diffDays }} Hari Lagi
                                    </span>
                                @endif
                            @endif
                        </div>
                        <span class="text-xs font-semibold {{ $effectiveStatus === 'selesai' ? 'text-[#64748B]' : 'text-[#166534]' }}">
                            {{ $j->tanggal_pelaksanaan->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    <h3 class="font-bold text-base text-[#0F2418] mb-1">{{ $j->tema_kegiatan }}</h3>
                    <p class="text-xs text-[#475569] mb-3 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>{{ $j->posyandu?->nama_posyandu }}</span>
                    </p>

                    <div class="space-y-1.5 text-xs text-[#334155] bg-[#F8FAF8] p-3 rounded-2xl border border-[#163323]/20">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }} WIB</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $j->lokasi ?? $j->posyandu?->alamat }}</span>
                        </div>
                    </div>
                </div>

                @if(auth()->user()->isOrangTua())
                    @php
                        $myBalitaIds = auth()->user()->orangTua?->balita->pluck('id')->toArray() ?? [];
                        $attended = $j->kunjunganPosyandu->whereIn('balita_id', $myBalitaIds)->first();
                    @endphp
                    <div class="mt-4 pt-4 border-t border-[#E2EBE5] flex items-center justify-between">
                        @if($attended)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#DCFCE7] text-[#15803D]">
                                <svg class="w-3.5 h-3.5 text-[#15803D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Ananda Tercatat Hadir</span>
                            </span>
                        @elseif($effectiveStatus === 'selesai')
                            <span class="text-xs text-[#64748B] italic">Sesi kegiatan telah selesai</span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-[#EDFBD3] text-[#0F2418]">
                                <svg class="w-3.5 h-3.5 text-[#0F2418]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Jadwal Mendatang</span>
                            </span>
                        @endif
                    </div>
                @else
                    <div class="mt-4 pt-4 border-t border-[#E2EBE5] flex items-center justify-between">
                        <span class="text-xs text-[#475569]">{{ $j->kunjunganPosyandu->count() }} Balita Hadir</span>
                        @if($effectiveStatus === 'selesai')
                            <a href="{{ route('jadwal.show', $j) }}" class="px-3.5 py-1.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-gray-100 transition">
                                Rekap Presensi &rarr;
                            </a>
                        @else
                            <a href="{{ route('jadwal.show', $j) }}" class="px-4 py-1.5 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition">
                                Meja Presensi &rarr;
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-3xl p-10 text-center border-2 border-[#163323]/25 shadow-xs space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-2xl mx-auto shadow-2xs">
                    🗓️
                </div>
                <h4 class="text-sm font-bold text-[#0F2418]">
                    {{ $statusTab === 'mendatang' ? 'Tidak Ada Agenda Jadwal Mendatang' : ($statusTab === 'selesai' ? 'Belum Ada Riwayat Agenda Selesai' : 'Belum Ada Agenda Jadwal Posyandu') }}
                </h4>
                <p class="text-xs text-[#475569] max-w-md mx-auto">
                    {{ $statusTab === 'mendatang' 
                        ? 'Seluruh kegiatan posyandu sebelumnya telah selesai dilaksanakan. Anda dapat melihat riwayat agenda di tab "Riwayat Selesai" atau membuat jadwal kegiatan baru.' 
                        : 'Belum ada agenda kegiatan posyandu yang tersimpan pada kategori ini.' }}
                </p>
                @if(auth()->user()->isKader() || auth()->user()->isAdmin())
                <div class="pt-2">
                    <a href="{{ route('jadwal.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs">
                        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Buat Jadwal Posyandu Baru</span>
                    </a>
                </div>
                @endif
            </div>
        @endforelse
    </div>

    @if($jadwals->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-[#E2EBE5]">
            {{ $jadwals->links() }}
        </div>
    @endif
</div>
@endsection
