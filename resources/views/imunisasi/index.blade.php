{{-- Tampilan Master & Riwayat Imunisasi | Data dari ImunisasiController::index() | Simpan vaksin baru lewat ImunisasiController::storeRiwayat() --}}
@extends('layouts.app')

@section('title', auth()->user()->isOrangTua() ? 'Buku Rekam Imunisasi Buah Hati' : 'Manajemen & Riwayat Imunisasi')
@section('header_title', auth()->user()->isOrangTua() ? 'Buku & Jadwal Imunisasi Buah Hati' : 'Jadwal & Catatan Imunisasi Balita')
@section('header_subtitle', auth()->user()->isOrangTua() ? 'Pantau jadwal rekomendasi vaksin nasional dan catatan riwayat imunisasi si kecil.' : 'Master vaksinasi dasar lengkap dan log pemberian vaksin di posyandu.')

@section('topbar_actions')
@if(auth()->user()->isOrangTua())
<a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#F8FAF8] transition shadow-xs">
    <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    <span>Kembali ke Dashboard</span>
</a>
@endif
@endsection

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#64748B] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418]">Imunisasi Balita</span>
    </nav>

    @if(auth()->user()->isOrangTua())
    <!-- ==================== TAMPILAN KHUSUS ORANG TUA ==================== -->

    <!-- Banner Edukasi & Pengingat Imunisasi -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center text-xl flex-shrink-0 font-bold border border-[#163323]/15 shadow-2xs">
                💉
            </div>
            <div>
                <h3 class="font-extrabold text-base text-[#0F2418]">Buku Catatan Imunisasi Digital Buah Hati</h3>
                <p class="text-xs text-[#64748B] mt-0.5 leading-relaxed">
                    Halaman ini otomatis menghitung status kelengkapan vaksinasi ananda berdasarkan usia saat ini sesuai standar Kementerian Kesehatan RI.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0 self-start sm:self-auto">
            <span class="px-3 py-1.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-bold shadow-2xs">
                Standar Kemenkes RI & WHO
            </span>
        </div>
    </div>

    <!-- Rekam Imunisasi per Buah Hati -->
    <div class="space-y-6">
        @forelse($balitaList as $anak)
            @php
                $vaksinDiterima = $anak->riwayatImunisasi->where('status', 'diberikan');
                $vaksinDiterimaIds = $vaksinDiterima->pluck('jenis_imunisasi_id')->toArray();
                $totalWajib = $jenisImunisasi->where('is_mandatory', true)->count();
                $totalSelesai = count(array_intersect($vaksinDiterimaIds, $jenisImunisasi->where('is_mandatory', true)->pluck('id')->toArray()));
                $persentase = $totalWajib > 0 ? round(($totalSelesai / $totalWajib) * 100) : 0;
                
                $jatuhTempo = $anak->vaksin_jatuh_tempo ?? collect();
                $terlewat = $anak->vaksin_terlewat ?? collect();
                $mendatang = $anak->vaksin_mendatang ?? collect();
                $jadwalPosyandu = $anak->jadwal_terdekat;
            @endphp
            <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs space-y-6">
                <!-- Header Profil Ananda -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-[#F1F5F9] gap-4">
                    <div class="flex items-center gap-3.5">
                        @if($anak->foto_url)
                            <img src="{{ $anak->foto_url }}" alt="{{ $anak->nama_lengkap }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-[#163323]/20 shadow-xs flex-shrink-0">
                        @else
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-extrabold text-xl shadow-xs flex-shrink-0 border-2 border-[#163323]/15
                                {{ $anak->jenis_kelamin === 'L' ? 'bg-[#EDFBD3] text-[#0F2418]' : 'bg-[#FEF2F2] text-[#C2410C]' }}">
                                {{ strtoupper(substr($anak->nama_lengkap, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h3 class="font-extrabold text-base text-[#0F2418] flex items-center gap-2">
                                <span>{{ $anak->nama_lengkap }}</span>
                                @if($anak->nama_panggilan)
                                    <span class="text-xs font-semibold text-[#64748B]">({{ $anak->nama_panggilan }})</span>
                                @endif
                            </h3>
                            <p class="text-xs text-[#64748B] mt-0.5">
                                {{ $anak->jenis_kelamin_label }} • Usia <strong>{{ $anak->usia_formatted }}</strong>
                                <span class="mx-1">•</span> Lahir: {{ $anak->tanggal_lahir->format('d F Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:items-end gap-1.5 text-xs">
                        <span class="px-3 py-1 rounded-full font-semibold bg-[#F8FAF8] text-[#0F2418] border border-[#E2E8F0] inline-block">
                            {{ $anak->posyandu?->nama_posyandu ?? 'Unit Posyandu' }}
                        </span>
                        <a href="{{ route('balita.show', $anak) }}" class="text-[#166534] font-bold hover:text-[#0F2418] inline-flex items-center gap-1 text-[11px] transition">
                            <span>Buka Buku KMS & Grafik</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Progress Bar Capaian Imunisasi Wajib -->
                <div class="bg-[#F8FAF8] rounded-2xl p-4 border border-[#CBD5E1]/70">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs mb-2 gap-1">
                        <span class="font-bold text-[#0F2418]">Capaian Vaksinasi Dasar Nasional:</span>
                        <span class="font-extrabold text-[#166534]">{{ $totalSelesai }} dari {{ $totalWajib }} Vaksin Selesai Diterima ({{ $persentase }}% Lengkap)</span>
                    </div>
                    <div class="w-full bg-[#E2E8F0] rounded-full h-2.5 overflow-hidden">
                        <div class="bg-[#163323] h-2.5 rounded-full transition-all duration-500" style="width: {{ max($persentase, 6) }}%"></div>
                    </div>
                </div>

                <!-- ==================== KOTAK PEMBERITAHUAN & PERINGATAN VAKSINASI CERDAS ==================== -->
                <div class="space-y-3">
                    @if($jatuhTempo->isNotEmpty())
                        <!-- ALERT UTAMA: Waktunya Vaksin Sekarang (Jatuh Tempo Usia Ini) -->
                        <div class="rounded-3xl p-5 bg-[#FFFBEB] border-2 border-amber-300 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-11 h-11 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-bold text-xl flex-shrink-0 shadow-xs">
                                    🔔
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="font-extrabold text-sm text-[#0F2418]">
                                            Waktunya Vaksin Bulan Ini (Usia {{ $anak->usia_formatted }})!
                                        </h4>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#163323] text-[#BAF817] tracking-wide">
                                            Jadwal Saat Ini
                                        </span>
                                    </div>
                                    <p class="text-xs text-[#334155] mt-1 leading-relaxed">
                                        Ananda <strong>{{ $anak->nama_lengkap }}</strong> saat ini telah berusia <strong>{{ $anak->usia_formatted }}</strong>. Vaksin yang direkomendasikan untuk segera didapatkan di posyandu adalah:
                                    </p>
                                    <div class="flex flex-wrap gap-2 mt-2.5">
                                        @foreach($jatuhTempo as $jt)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white text-[#0F2418] border border-[#CBD5E1] font-bold text-xs shadow-2xs">
                                                <span>💉 {{ $jt->nama_vaksin }}</span>
                                                <span class="text-[10px] text-[#166534] font-semibold">(Usia {{ $jt->usia_wajib_bulan }} Bulan)</span>
                                            </span>
                                        @endforeach
                                    </div>
                                    @if($jadwalPosyandu)
                                        <div class="mt-3 p-3 rounded-2xl bg-white border border-[#CBD5E1] flex items-center gap-2 text-xs text-[#334155]">
                                            <svg class="w-4 h-4 text-[#166534] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span>
                                                Sesi Posyandu Terdekat: <strong>{{ $jadwalPosyandu->tanggal_pelaksanaan->format('l, d F Y') }}</strong> ({{ substr($jadwalPosyandu->jam_mulai,0,5) }} - {{ substr($jadwalPosyandu->jam_selesai,0,5) }} WIB) di <strong>{{ $jadwalPosyandu->posyandu?->nama_posyandu }}</strong>. Bawa Buku KIA fisik!
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($terlewat->isNotEmpty())
                        <!-- PERINGATAN: Vaksin Terlewat / Belum Tercatat -->
                        <div class="rounded-3xl p-4 sm:p-5 bg-[#FEF2F2]/60 border-2 border-rose-200 flex flex-col sm:flex-row items-start gap-3.5 shadow-2xs">
                            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg flex-shrink-0 mt-0.5">
                                ⚠️
                            </div>
                            <div class="text-xs text-rose-950 leading-relaxed flex-1">
                                <span class="font-extrabold block text-sm mb-0.5 text-rose-900">Pemberitahuan: Ada Vaksin Usia Dini yang Belum Tercatat di Sistem Posyandu</span>
                                <span>Vaksin berikut belum tercatat di data posyandu ananda: <strong>{{ $terlewat->pluck('nama_vaksin')->implode(', ') }}</strong>.</span>
                                <div class="mt-2 text-[11px] text-[#334155] bg-white p-3 rounded-2xl border border-rose-200">
                                    💡 <strong>Panduan untuk Orang Tua:</strong> Jika ananda sudah disuntik saat baru lahir di Rumah Sakit atau Bidan Praktik Mandiri, silakan tunjukkan catatan surat lahir / Buku KIA kepada kader posyandu agar dicatat ke sistem. Jika memang belum disuntik, konsultasikan dengan Bidan Desa mengenai <em>imunisasi kejar (catch-up)</em>.
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($jatuhTempo->isEmpty() && $terlewat->isEmpty())
                        <!-- SEMUA LENGKAP SAMPAI USIA INI -->
                        <div class="rounded-3xl p-4 sm:p-5 bg-[#F4F9F1] border-2 border-[#163323]/15 flex items-center justify-between gap-3 shadow-xs">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-bold text-lg flex-shrink-0 shadow-xs">
                                    ✔
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-[#0F2418]">Vaksinasi Sesuai Jadwal Usia!</h4>
                                    <p class="text-xs text-[#334155] mt-0.5">Semua vaksin wajib untuk kelompok usia ananda saat ini sudah tercatat lengkap di sistem Posyandu.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ==================== DAFTAR IMUNISASI YANG HARUS DILALUI BALITA ==================== -->
                <div class="space-y-4 pt-2">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-[#F1F5F9] gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                                <h4 class="font-extrabold text-sm text-[#0F2418]">Tahapan Vaksinasi Dasar Nasional yang Harus Dilalui</h4>
                            </div>
                            <p class="text-xs text-[#64748B] mt-0.5">Daftar 12 tahapan vaksinasi wajib Kemenkes RI dari usia 0 bulan hingga 9 bulan beserta status capaian ananda saat ini</p>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap text-xs">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-[#EDFBD3] text-[#163323] border border-[#163323]/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#166534]"></span> Sudah Diberikan
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-[#163323] text-[#BAF817] shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#BAF817]"></span> Waktunya Bulan Ini
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-[#F8FAF8] text-[#64748B] border border-[#CBD5E1]">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Menunggu Usia
                            </span>
                        </div>
                    </div>

                    <!-- Grid Kartu Vaksinasi Lengkap -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
                        @foreach($jenisImunisasi as $vaksin)
                        @php
                            $isOral = str_contains(strtolower($vaksin->nama_vaksin), 'tetes') || str_contains(strtolower($vaksin->nama_vaksin), 'bopv');
                            $isNewborn = $vaksin->usia_wajib_bulan === 0;
                            $riwayat = $anak->riwayatImunisasi->firstWhere('jenis_imunisasi_id', $vaksin->id);
                            $sudahDiberikan = $riwayat && $riwayat->status === 'diberikan';
                            $isJatuhTempo = !$sudahDiberikan && $anak->usia_bulan == $vaksin->usia_wajib_bulan;
                            $isTerlewat = !$sudahDiberikan && $anak->usia_bulan > $vaksin->usia_wajib_bulan;
                            $isMendatang = !$sudahDiberikan && $anak->usia_bulan < $vaksin->usia_wajib_bulan;
                        @endphp
                        <div class="p-4 rounded-2xl border-2 transition duration-150 flex flex-col justify-between shadow-xs
                            {{ $sudahDiberikan ? 'bg-[#F4F9F1] border-[#163323]/20' : ($isJatuhTempo ? 'bg-white border-[#163323] shadow-sm ring-1 ring-[#163323]/20' : ($isTerlewat ? 'bg-rose-50/50 border-rose-200' : 'bg-white border-[#E2E8F0]')) }}">
                            
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-xs flex-shrink-0
                                            {{ $sudahDiberikan ? 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/20' : 'bg-[#F8FAF8] text-[#163323] border border-[#CBD5E1]' }}">
                                            @if($sudahDiberikan)
                                                ✔
                                            @elseif($isOral)
                                                💧
                                            @elseif($isNewborn)
                                                👶
                                            @else
                                                💉
                                            @endif
                                        </div>
                                        <h5 class="text-xs font-black text-[#0F2418] leading-tight">
                                            {{ $vaksin->nama_vaksin }}
                                        </h5>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F8FAF8] text-[#163323] border border-[#CBD5E1] shadow-2xs flex-shrink-0">
                                        Usia {{ $vaksin->usia_wajib_bulan }} Bln
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#64748B] leading-relaxed mt-1">
                                    {{ $vaksin->deskripsi ?? 'Vaksinasi wajib dasar untuk proteksi optimal balita.' }}
                                </p>
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-[#E2E8F0]/70 space-y-2">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="inline-flex items-center gap-1 font-semibold text-[#166534]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#16A34A]"></span>
                                        <span>{{ $isOral ? 'Tetes Oral' : 'Suntikan Intramuskular' }}</span>
                                    </span>
                                    <span class="text-[10px] text-[#64748B] font-bold">Kemenkes RI</span>
                                </div>

                                @if($sudahDiberikan)
                                    <div class="p-2 rounded-xl bg-[#EDFBD3] border border-[#163323]/20 flex items-center justify-between gap-1.5">
                                        <div class="flex items-center gap-1 text-[11px] font-bold text-[#163323]">
                                            <svg class="w-3.5 h-3.5 text-[#166534] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>Selesai ({{ $riwayat->tanggal_imunisasi->format('d/m/Y') }})</span>
                                        </div>
                                        @if($riwayat->foto_url)
                                            <button type="button" onclick="showPhotoModal('{{ $riwayat->foto_url }}', 'Bukti Vaksin {{ addslashes($vaksin->nama_vaksin) }} - {{ addslashes($anak->nama_lengkap) }}')"
                                                class="text-[10px] font-bold text-[#166534] underline hover:text-[#0F2418] cursor-pointer">
                                                Lihat Foto
                                            </button>
                                        @endif
                                    </div>
                                @elseif($isJatuhTempo)
                                    <div class="p-2 rounded-xl bg-[#163323] text-[#BAF817] font-extrabold text-[11px] flex items-center justify-center gap-1 shadow-xs">
                                        <span>🔔 Waktunya Bulan Ini!</span>
                                    </div>
                                @elseif($isTerlewat)
                                    <div class="p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 font-bold text-[10.5px] flex items-center justify-center gap-1">
                                        <span>⚠️ Belum Tercatat (Kejar)</span>
                                    </div>
                                @else
                                    <div class="p-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#64748B] font-semibold text-[10.5px] flex items-center justify-center gap-1">
                                        <span>⏳ Menunggu Usia {{ $vaksin->usia_wajib_bulan }} Bulan</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Riwayat Imunisasi Balita -->
                <div class="space-y-3 pt-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                            <h4 class="font-extrabold text-sm text-[#0F2418]">Catatan Log Medis Vaksinasi yang Telah Diterima</h4>
                        </div>
                        <span class="text-xs text-[#64748B]">Buku KIA Meja 4: <strong class="text-[#0F2418]">{{ $anak->riwayatImunisasi->count() }} Kali Imunisasi</strong></span>
                    </div>
                        <span class="text-xs text-[#64748B]">Capaian: <strong class="text-[#0F2418]">{{ $persentase }}% Lengkap</strong></span>
                    </div>

                    @if($anak->riwayatImunisasi->isNotEmpty())
                        <div class="overflow-x-auto rounded-2xl border-2 border-[#163323]/15 shadow-2xs">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-[#475569] uppercase text-[10px] tracking-wider">
                                    <tr>
                                        <th class="py-3 px-3.5">Tanggal Suntik</th>
                                        <th class="py-3 px-3.5">Nama Vaksin</th>
                                        <th class="py-3 px-3.5">Usia Saat Vaksin</th>
                                        <th class="py-3 px-3.5">Nomor Batch</th>
                                        <th class="py-3 px-3.5">Status</th>
                                        <th class="py-3 px-3.5">Bukti Foto</th>
                                        <th class="py-3 px-3.5">Petugas / Kader</th>
                                        <th class="py-3 px-3.5">Catatan Reaksi / KIPI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F1F5F9]">
                                    @foreach($anak->riwayatImunisasi as $ri)
                                    <tr class="hover:bg-[#F8FAF8] transition">
                                        <td class="py-3 px-3.5 font-bold text-[#0F2418]">{{ $ri->tanggal_imunisasi->format('d/m/Y') }}</td>
                                        <td class="py-3 px-3.5 font-bold text-[#0F2418]">{{ $ri->jenisImunisasi?->nama_vaksin }}</td>
                                        <td class="py-3 px-3.5 text-[#334155]">{{ $ri->usia_saat_vaksin_bulan }} bulan</td>
                                        <td class="py-3 px-3.5 text-[#64748B] font-mono text-[11px]">{{ $ri->nomor_batch_vaksin ?? '-' }}</td>
                                        <td class="py-3 px-3.5 whitespace-nowrap">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                                {{ $ri->status === 'diberikan' ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FEF3C7] text-[#B45309]' }}">
                                                {{ ucfirst($ri->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3.5 whitespace-nowrap">
                                            @if($ri->foto_url)
                                                <button type="button" onclick="showPhotoModal('{{ $ri->foto_url }}', 'Bukti Vaksin {{ addslashes($ri->jenisImunisasi?->nama_vaksin) }} - {{ addslashes($anak->nama_lengkap) }}')"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] font-bold text-[10px] hover:bg-[#163323] hover:text-white transition cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    <span>Lihat Foto</span>
                                                </button>
                                            @else
                                                <span class="text-[11px] text-[#94A3B8]">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3.5 text-[#334155]">{{ $ri->petugas?->name ?? 'Kader Posyandu' }}</td>
                                        <td class="py-3 px-3.5 text-[#64748B] italic">{{ $ri->catatan_kipi ?? 'Tidak ada keluhan/reaksi' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] text-center text-xs text-[#64748B] italic">
                            Belum ada riwayat vaksinasi yang dicatat oleh petugas posyandu untuk ananda {{ $anak->nama_lengkap }}.
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="bg-white rounded-3xl p-8 text-center border-2 border-[#163323]/15 shadow-xs">
                <div class="w-16 h-16 rounded-full bg-[#EDFBD3] text-[#163323] flex items-center justify-center mx-auto text-2xl font-bold mb-3">
                    👶
                </div>
                <h4 class="text-base font-extrabold text-[#0F2418]">Belum Ada Data Buah Hati Terdaftar</h4>
                <p class="text-xs text-[#64748B] mt-1 max-w-md mx-auto">
                    Daftarkan buah hati Anda untuk mulai memantau buku rekam imunisasi dan pengingat jadwal vaksin posyandu secara otomatis.
                </p>
                <div class="mt-4">
                    <a href="{{ route('register.balita') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                        + Daftarkan Buah Hati
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Panduan Edukasi Imunisasi untuk Orang Tua -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-5 border-b border-[#F1F5F9] gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                    <h3 class="font-extrabold text-base text-[#0F2418]">Panduan Edukasi Imunisasi Dasar Lengkap (Kemenkes RI)</h3>
                </div>
                <p class="text-xs text-[#64748B] mt-0.5">Mengapa buah hati wajib mendapatkan tahapan imunisasi dasar tepat waktu?</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#EDFBD3] text-[#163323] text-[11px] font-bold border border-[#163323]/15 self-start sm:self-auto">
                Buku KIA Resmi
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] border border-[#163323]/15 flex items-center justify-center font-bold text-sm mb-2.5">
                    👶
                </div>
                <h5 class="text-xs font-black text-[#0F2418]">Usia 0 – 1 Bulan</h5>
                <p class="text-[11px] text-[#64748B] mt-1 leading-relaxed">
                    <strong>Hepatitis B-0, BCG, & Polio 1</strong> melindungi organ vital bayi baru lahir dari infeksi hepatitis B vertikal dan TBC selaput otak.
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] border border-[#163323]/15 flex items-center justify-center font-bold text-sm mb-2.5">
                    🛡️
                </div>
                <h5 class="text-xs font-black text-[#0F2418]">Usia 2 – 4 Bulan</h5>
                <p class="text-[11px] text-[#64748B] mt-1 leading-relaxed">
                    <strong>DPT-HB-Hib, Polio Tetes/Suntik, & PCV</strong> membentengi si kecil dari difteri, batuk rejan 100 hari, tetanus, kelumpuhan polio, dan radang paru (pneumonia).
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] border border-[#163323]/15 flex items-center justify-center font-bold text-sm mb-2.5">
                    🌟
                </div>
                <h5 class="text-xs font-black text-[#0F2418]">Usia 9 Bulan</h5>
                <p class="text-[11px] text-[#64748B] mt-1 leading-relaxed">
                    <strong>Campak-Rubella (MR)</strong> memberikan perlindungan puncak terhadap komplikasi kebutaan, radang otak, dan campak jerman saat daya tahan bawaan ibu mulai menurun.
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/70">
                <div class="w-9 h-9 rounded-xl bg-[#EDFBD3] text-[#163323] border border-[#163323]/15 flex items-center justify-center font-bold text-sm mb-2.5">
                    📋
                </div>
                <h5 class="text-xs font-black text-[#0F2418]">Tips untuk Bunda & Ayah</h5>
                <p class="text-[11px] text-[#64748B] mt-1 leading-relaxed">
                    Selalu bawa <strong>Buku KIA Fisik</strong> setiap datang ke Posyandu. Beri ASI lebih sering jika ananda mengalami demam ringan pasca penyuntikan.
                </p>
            </div>
        </div>
    </div>

    @else
    <!-- ==================== TAMPILAN KHUSUS KADER & ADMIN ==================== -->

    <!-- Grid: Master Vaksin & Form Pencatatan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Master Jenis Imunisasi (Tampilan Visual Baru) -->
        <div class="{{ auth()->user()->isKader() ? 'lg:col-span-2' : 'lg:col-span-3' }} bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-5 border-b border-[#F1F5F9] gap-2">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                            <h3 class="font-extrabold text-base text-[#0F2418]">Daftar Vaksinasi Dasar Lengkap Nasional</h3>
                        </div>
                        <p class="text-xs text-[#64748B] mt-0.5">Rekomendasi usia pemberian vaksin menurut Kementerian Kesehatan RI & Standar WHO</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#EDFBD3] text-[#163323] text-[11px] font-bold border border-[#163323]/15 flex-shrink-0 self-start sm:self-auto">
                        {{ $jenisImunisasi->count() }} Vaksin Wajib Terintegrasi
                    </span>
                </div>

                <div class="grid grid-cols-1 {{ auth()->user()->isKader() ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-4">
                    @foreach($jenisImunisasi as $vaksin)
                    @php
                        $isOral = str_contains(strtolower($vaksin->nama_vaksin), 'tetes') || str_contains(strtolower($vaksin->nama_vaksin), 'bopv');
                        $isNewborn = $vaksin->usia_wajib_bulan === 0;
                    @endphp
                    <div class="p-4 rounded-2xl bg-[#F8FAF8] border border-[#E2E8F0] hover:border-[#163323]/30 transition duration-150 flex flex-col justify-between group shadow-2xs">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-xl {{ $isOral ? 'bg-cyan-100 text-cyan-800' : ($isNewborn ? 'bg-rose-100 text-rose-800' : 'bg-[#EDFBD3] text-[#163323]') }} flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ $isOral ? '💧' : ($isNewborn ? '👶' : '💉') }}
                                    </div>
                                    <h4 class="text-xs font-black text-[#0F2418] leading-tight group-hover:text-[#166534] transition">
                                        {{ $vaksin->nama_vaksin }}
                                    </h4>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-white text-[#163323] border border-[#CBD5E1] shadow-2xs flex-shrink-0">
                                    Usia {{ $vaksin->usia_wajib_bulan }} Bln
                                </span>
                            </div>
                            <p class="text-[11px] text-[#64748B] leading-relaxed mt-1">
                                {{ $vaksin->deskripsi ?? 'Vaksinasi wajib dasar untuk proteksi optimal balita.' }}
                            </p>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-[#E2E8F0] flex items-center justify-between text-[10px] text-[#64748B]">
                            <span class="inline-flex items-center gap-1 font-semibold text-[#166534]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#16A34A]"></span>
                                <span>{{ $isOral ? 'Tetes Oral' : 'Suntikan Intramuskular' }}</span>
                            </span>
                            <span class="font-bold text-[#0F2418]">Kemenkes RI</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Form Catat Imunisasi (Hanya Kader / Petugas) -->
        @if(auth()->user()->isKader())
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs flex flex-col justify-between">
            <div>
                <div class="pb-3 mb-4 border-b border-[#F1F5F9]">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                        <h3 class="font-extrabold text-base text-[#0F2418]">Catat Pemberian Vaksin</h3>
                    </div>
                    <p class="text-xs text-[#64748B] mt-0.5">Input data vaksinasi yang telah disuntikkan ke balita binaan</p>
                </div>

                <form action="{{ route('imunisasi.storeRiwayat') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="balita_id" class="block text-xs font-bold text-[#0F2418] mb-1">Balita Penerima *</label>
                        <select name="balita_id" id="balita_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                            <option value="">-- Pilih Balita Binaan --</option>
                            @foreach($balitaList as $b)
                                <option value="{{ $b->id }}">{{ $b->nama_lengkap }} (Usia: {{ $b->usia_formatted }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jenis_imunisasi_id" class="block text-xs font-bold text-[#0F2418] mb-1">Jenis Vaksin *</label>
                        <select name="jenis_imunisasi_id" id="jenis_imunisasi_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                            <option value="">-- Pilih Vaksin --</option>
                            @foreach($jenisImunisasi as $vi)
                                <option value="{{ $vi->id }}">{{ $vi->nama_vaksin }} (Usia: {{ $vi->usia_wajib_bulan }} bln)</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tanggal_imunisasi" class="block text-xs font-bold text-[#0F2418] mb-1">Tanggal Imunisasi *</label>
                        <input type="date" id="tanggal_imunisasi" name="tanggal_imunisasi" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                    </div>

                    <div>
                        <label for="nomor_batch_vaksin" class="block text-xs font-bold text-[#0F2418] mb-1">Nomor Batch Vaksin</label>
                        <input type="text" id="nomor_batch_vaksin" name="nomor_batch_vaksin" placeholder="Contoh: B-2026-X"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                    </div>

                    <div> 
                        <label for="status" class="block text-xs font-bold text-[#0F2418] mb-1">Status Pemberian *</label>
                        <select name="status" id="status" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                            <option value="diberikan">Diberikan</option>
                            <option value="ditunda">Ditunda (Sakit / Alasan Medis)</option>
                        </select>
                    </div>

                    <div>
                        <label for="catatan_kipi" class="block text-xs font-bold text-[#0F2418] mb-1">Catatan Reaksi / KIPI</label>
                        <textarea name="catatan_kipi" id="catatan_kipi" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition" placeholder="Misal: Demam ringan pasca suntik"></textarea>
                    </div>

                    <div>
                        <label for="foto_dokumentasi_imunisasi" class="block text-xs font-bold text-[#0F2418] mb-1">Foto Bukti Pemberian Vaksin (Opsional)</label>
                        <input type="file" id="foto_dokumentasi_imunisasi" name="foto_dokumentasi" accept="image/*"
                            class="w-full text-xs text-[#64748B] file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-[#163323] file:text-white hover:file:bg-[#102419] cursor-pointer">
                        <span class="text-[10px] text-[#64748B] block mt-1">Foto saat vaksin disuntikkan/diteteskan atau foto stiker vial vaksin.</span>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs flex items-center justify-center gap-2 mt-2">
                        <span>Simpan Riwayat Vaksin</span>
                        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- Log Pemberian Vaksinasi Terkini Posyandu Binaan -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-[#163323]/15 shadow-xs">
        <div class="pb-3 mb-4 border-b border-[#F1F5F9]">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#163323]"></span>
                <h3 class="font-extrabold text-base text-[#0F2418]">Log Pemberian Imunisasi Terkini (Posyandu Binaan)</h3>
            </div>
            <p class="text-xs text-[#64748B] mt-0.5">Catatan imunisasi balita yang telah diinput ke dalam sistem oleh kader posyandu</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAF8] text-[#475569] uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-3.5 rounded-l-xl">Tanggal</th>
                        <th class="py-3 px-3.5">Nama Balita</th>
                        <th class="py-3 px-3.5">Posyandu</th>
                        <th class="py-3 px-3.5">Jenis Vaksin</th>
                        <th class="py-3 px-3.5">Usia Saat Vaksin</th>
                        <th class="py-3 px-3.5">No. Batch</th>
                        <th class="py-3 px-3.5">Status</th>
                        <th class="py-3 px-3.5">Bukti Foto</th>
                        <th class="py-3 px-3.5 rounded-r-xl">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse($riwayatList as $ri)
                    <tr class="hover:bg-[#F8FAF8] transition">
                        <td class="py-3.5 px-3.5 font-bold text-[#0F2418] whitespace-nowrap">{{ $ri->tanggal_imunisasi->format('d/m/Y') }}</td>
                        <td class="py-3.5 px-3.5 font-bold text-[#0F2418]">
                            <a href="{{ route('balita.show', $ri->balita_id) }}" class="hover:text-[#166534] transition">
                                {{ $ri->balita?->nama_lengkap }}
                            </a>
                        </td>
                        <td class="py-3.5 px-3.5 text-[#64748B] whitespace-nowrap">{{ $ri->balita?->posyandu?->nama_posyandu ?? '-' }}</td>
                        <td class="py-3.5 px-3.5 font-bold text-[#0F2418] whitespace-nowrap">
                            <span class="inline-flex items-center gap-1">
                                <span>💉</span>
                                <span>{{ $ri->jenisImunisasi?->nama_vaksin }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-3.5 text-[#334155] whitespace-nowrap">{{ $ri->usia_saat_vaksin_bulan }} bulan</td>
                        <td class="py-3.5 px-3.5 text-[#64748B] font-mono text-[11px] whitespace-nowrap">{{ $ri->nomor_batch_vaksin ?? '-' }}</td>
                        <td class="py-3.5 px-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#DCFCE7] text-[#15803D]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                                <span class="capitalize">{{ $ri->status }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-3.5 whitespace-nowrap">
                            @if($ri->foto_url)
                                <button type="button" onclick="showPhotoModal('{{ $ri->foto_url }}', 'Bukti Vaksin {{ addslashes($ri->jenisImunisasi?->nama_vaksin) }} - {{ addslashes($ri->balita?->nama_lengkap) }}')"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] font-bold text-[10px] hover:bg-[#163323] hover:text-white transition cursor-pointer shadow-2xs">
                                    <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Foto</span>
                                </button>
                            @else
                                <span class="text-[11px] text-[#94A3B8]">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3.5 whitespace-nowrap">
                            @if($ri->petugas_id === auth()->id())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#EDFBD3] text-[#163323] border border-[#163323]/25 shadow-2xs" title="Imunisasi dicatat oleh Anda">
                                    <svg class="w-3 h-3 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $ri->petugas?->name }} (Anda)</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#64748B]">
                                    <svg class="w-3 h-3 text-[#94A3B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>{{ $ri->petugas?->name ?? 'Petugas Posyandu' }}</span>
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-8 text-[#64748B]">Belum ada riwayat imunisasi yang dicatat di posyandu binaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($riwayatList->hasPages())
        <div class="mt-4 pt-3 border-t border-[#E2E8F0] bg-[#F8FAF8] rounded-b-2xl p-3">
            {{ $riwayatList->links() }}
        </div>
        @endif
    </div>
    @endif

</div>

<!-- Modal Preview Foto Dokumentasi Imunisasi -->
<div id="modalPhotoPreview" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 border border-[#E2EBE5] shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2EBE5] mb-3">
            <h4 id="photoModalTitle" class="font-extrabold text-sm text-[#0F2418] truncate">Dokumentasi Vaksinasi</h4>
            <button type="button" onclick="document.getElementById('modalPhotoPreview').classList.add('hidden')"
                    class="w-8 h-8 rounded-full bg-[#F8FAF8] text-[#64748B] hover:text-[#0F2418] border border-[#CBD5E1] flex items-center justify-center font-bold text-xs">
                ✕
            </button>
        </div>
        <div class="rounded-2xl overflow-hidden bg-black/5 border border-[#CBD5E1]/40 flex items-center justify-center max-h-[70vh]">
            <img id="photoModalImg" src="" alt="Bukti Foto" class="w-full h-auto max-h-[65vh] object-contain">
        </div>
    </div>
</div>

<script>
function showPhotoModal(url, title) {
    document.getElementById('photoModalImg').src = url;
    document.getElementById('photoModalTitle').innerText = title || 'Dokumentasi Foto';
    document.getElementById('modalPhotoPreview').classList.remove('hidden');
}
</script>
@endsection