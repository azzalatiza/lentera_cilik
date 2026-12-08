{{-- Form Buat Jadwal Posyandu Baru | Ditampilkan JadwalController::create() | Simpan ke tabel 'jadwal_posyandu' di JadwalController::store() --}}
@extends('layouts.app')

@section('title', 'Buat Jadwal Posyandu Baru')
@section('header_title', 'Tambah Agenda Kegiatan Posyandu')
@section('header_subtitle', 'Tentukan tanggal pelaksanaan, waktu, tema kegiatan, dan lokasi posyandu binaan.')

@section('topbar_actions')
<a href="{{ route('jadwal.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-bold hover:bg-[#F8FAF8] hover:border-[#163323] transition shadow-xs">
    <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    <span>Kembali ke Daftar Jadwal</span>
</a>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <a href="{{ route('jadwal.index') }}" class="hover:text-[#0F2418] font-medium transition">Jadwal Posyandu</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418]">Tambah Agenda Baru</span>
    </nav>

    <!-- Validation Errors Container -->
    @if (isset($errors) && $errors->any())
        <div class="p-5 rounded-3xl bg-[#FEE2E2] border border-[#FCA5A5] text-[#991B1B] shadow-xs">
            <div class="flex items-center gap-2.5 font-bold text-sm mb-2">
                <svg class="w-5 h-5 text-[#DC2626] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Mohon Periksa Kembali Isian Formulir Jadwal:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1 ml-1 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Two-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column: Formulir Input Agenda (8 Kolom di Layar Lebar) -->
        <div class="lg:col-span-7 xl:col-span-8 bg-white rounded-3xl p-6 sm:p-8 border-2 border-[#163323]/25 shadow-md space-y-6">

            <!-- Banner Unit Posyandu Pelaksana & Kader Pembuat -->
            <div>
                <label class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2">
                    Unit Posyandu Pelaksana <span class="text-[#DC2626]">*</span>
                </label>

                @if(auth()->user()->isKader() && auth()->user()->posyandu)
                    <input type="hidden" name="posyandu_id" id="posyandu_id" value="{{ auth()->user()->posyandu_id }}">
                    <div class="p-4 rounded-2xl bg-[#EDFBD3]/80 border-2 border-[#163323]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-bold text-lg flex-shrink-0 shadow-xs">
                                <svg class="w-6 h-6 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] text-[#166534] font-black uppercase tracking-wider block">Posyandu Binaan Resmi</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#163323] text-white">Unit Penugasan Anda</span>
                                </div>
                                <h4 class="font-extrabold text-base text-[#0F2418]" id="posyanduNameText">{{ auth()->user()->posyandu->nama_posyandu }}</h4>
                                <p class="text-[11px] text-[#475569] mt-0.5">
                                    {{ auth()->user()->posyandu->kelurahan_desa ? 'Wilayah ' . auth()->user()->posyandu->kelurahan_desa : 'Unit Terintegrasi' }} • Kader Pembuat: <strong>{{ auth()->user()->name }}</strong>
                                </p>
                            </div>
                        </div>
                        <div class="self-start sm:self-center">
                            <span class="px-3 py-1 rounded-xl bg-white border border-[#CBD5E1] text-[#166534] text-[11px] font-bold inline-flex items-center gap-1.5 shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-[#16A34A] animate-pulse"></span>
                                Terkunci Otomatis
                            </span>
                        </div>
                    </div>
                @else
                    <div class="relative">
                        <select name="posyandu_id" id="posyandu_id" required form="formJadwal" onchange="onPosyanduChange(this)"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20">
                            <option value="">-- Pilih Unit Posyandu Pelaksana --</option>
                            @foreach($posyanduList as $pos)
                                <option value="{{ $pos->id }}" {{ old('posyandu_id') == $pos->id ? 'selected' : '' }} data-nama="{{ $pos->nama_posyandu }}">
                                    {{ $pos->nama_posyandu }} ({{ $pos->kelurahan_desa ?? 'Puskesmas' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <form id="formJadwal" action="{{ route('jadwal.store') }}" method="POST" class="space-y-6">
                @csrf

                @if(auth()->user()->isKader() && auth()->user()->posyandu)
                    <input type="hidden" name="posyandu_id" value="{{ auth()->user()->posyandu_id }}">
                @endif

                <!-- Pilihan Cepat Tema (Quick Theme Selector) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider">
                            Pilihan Cepat Tema Kegiatan Posyandu
                        </label>
                        <span class="text-[11px] text-[#64748B] font-medium hidden sm:inline">Klik salah satu untuk mengisi otomatis</span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="setTema('Penimbangan Rutin Bulanan & Pemantauan KMS')"
                            class="px-3 py-1.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <span>⚖️</span>
                            <span>Penimbangan Rutin & KMS</span>
                        </button>
                        <button type="button" onclick="setTema('Bulan Penimbangan Serentak & Pemberian Vitamin A')"
                            class="px-3 py-1.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <span>💊</span>
                            <span>Bulan Timbang & Vitamin A</span>
                        </button>
                        <button type="button" onclick="setTema('Layanan Imunisasi Dasar Lengkap & Evaluasi Tumbuh Kembang')"
                            class="px-3 py-1.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <span>💉</span>
                            <span>Imunisasi Lengkap</span>
                        </button>
                        <button type="button" onclick="setTema('Penyuluhan Gizi Seimbang & Pembagian PMT Pemulihan')"
                            class="px-3 py-1.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <span>🥗</span>
                            <span>Penyuluhan Gizi & PMT</span>
                        </button>
                        <button type="button" onclick="setTema('Pelayanan Posyandu Terpadu Siklus Hidup Meja 1-5')"
                            class="px-3 py-1.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                            <span>🩺</span>
                            <span>Posyandu Meja 1-5 Terpadu</span>
                        </button>
                    </div>
                </div>

                <!-- Input Tema / Agenda Kegiatan -->
                <div>
                    <label for="tema_kegiatan" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2">
                        Tema / Agenda Kegiatan Utama <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#64748B]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </div>
                        <input type="text" id="tema_kegiatan" name="tema_kegiatan" value="{{ old('tema_kegiatan') }}" required
                            oninput="updateDurationAndPreview()"
                            class="w-full pl-10 pr-4 py-3 rounded-2xl bg-[#F8FAF8] border @error('tema_kegiatan') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20"
                            placeholder="Contoh: Penimbangan Rutin Bulanan & Pemberian Vitamin A">
                    </div>
                    <p class="text-[11px] text-[#64748B] mt-1.5 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Judul agenda ini akan langsung terlihat oleh bunda & ayah balita di beranda mereka.</span>
                    </p>
                </div>

                <!-- Waktu Pelaksanaan: Tanggal, Jam Mulai, Jam Selesai -->
                <div class="space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <!-- Tanggal -->
                        <div>
                            <label for="tanggal_pelaksanaan" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2">
                                Tanggal Pelaksanaan <span class="text-[#DC2626]">*</span>
                            </label>
                            <div class="relative">
                                <input type="date" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" 
                                    value="{{ old('tanggal_pelaksanaan', date('Y-m-d')) }}" required
                                    onchange="updateDurationAndPreview()"
                                    class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAF8] border @error('tanggal_pelaksanaan') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20">
                            </div>
                        </div>

                        <!-- Jam Mulai -->
                        <div>
                            <label for="jam_mulai" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2">
                                Jam Mulai <span class="text-[#DC2626]">*</span>
                            </label>
                            <div class="relative">
                                <input type="time" id="jam_mulai" name="jam_mulai" 
                                    value="{{ old('jam_mulai', '08:00') }}" required
                                    onchange="updateDurationAndPreview()"
                                    class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAF8] border @error('jam_mulai') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20">
                            </div>
                        </div>

                        <!-- Jam Selesai -->
                        <div>
                            <label for="jam_selesai" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2">
                                Jam Selesai <span class="text-[#DC2626]">*</span>
                            </label>
                            <div class="relative">
                                <input type="time" id="jam_selesai" name="jam_selesai" 
                                    value="{{ old('jam_selesai', '11:30') }}" required
                                    onchange="updateDurationAndPreview()"
                                    class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAF8] border @error('jam_selesai') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20">
                            </div>
                        </div>
                    </div>

                    <!-- Indikator Durasi Terhitung -->
                    <div id="durasiKeterangan" class="px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[11px] text-[#475569] flex items-center justify-between">
                        <span>⏱️ Estimasi Durasi: 3 Jam 30 Menit (08:00 s/d 11:30 WIB)</span>
                        <span class="text-[10px] text-[#64748B] font-semibold">Waktu Indonesia Barat</span>
                    </div>
                </div>

                <!-- Lokasi Pelaksanaan -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="lokasi" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider">
                            Lokasi Pelaksanaan / Titik Temu (Opsional)
                        </label>
                        <span class="text-[11px] text-[#64748B] font-medium hidden sm:inline">Pilihan cepat:</span>
                    </div>

                    <!-- Quick Location Chips -->
                    <div class="flex flex-wrap gap-2 mb-2.5">
                        <button type="button" onclick="setLokasi('Gedung Posyandu Utama')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            🏢 Gedung Posyandu Utama
                        </button>
                        <button type="button" onclick="setLokasi('Balai Warga / Balai RW 05')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            🏛️ Balai RW / Warga
                        </button>
                        <button type="button" onclick="setLokasi('Rumah Kader Ibu RT')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            🏡 Rumah Kader RT
                        </button>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#64748B]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}"
                            oninput="updateDurationAndPreview()"
                            class="w-full pl-10 pr-4 py-3 rounded-2xl bg-[#F8FAF8] border @error('lokasi') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20"
                            placeholder="Contoh: Balai RW 05 / Gedung Posyandu Dahlia 03">
                    </div>
                </div>

                <!-- Keterangan / Pengumuman untuk Orang Tua -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="keterangan" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider">
                            Keterangan Khusus & Pesan untuk Orang Tua (Opsional)
                        </label>
                        <span class="text-[11px] text-[#64748B] font-medium hidden sm:inline">Klik template untuk menambahkan:</span>
                    </div>

                    <!-- Quick Template Message Chips -->
                    <div class="flex flex-wrap gap-2 mb-2.5">
                        <button type="button" onclick="appendKeterangan('Harap membawa Buku KIA fisik')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            + Wajib Buku KIA
                        </button>
                        <button type="button" onclick="appendKeterangan('Bawa fotokopi KK untuk update data balita')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            + Bawa Fotokopi KK
                        </button>
                        <button type="button" onclick="appendKeterangan('Puasakan 15 menit sebelum vaksin polio oral')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            + Puasa Polio Tetes
                        </button>
                        <button type="button" onclick="appendKeterangan('Tersedia pembagian PMT makanan lokal bergizi')"
                            class="px-2.5 py-1 rounded-lg border border-[#CBD5E1] bg-[#F8FAF8] hover:bg-[#EDFBD3] hover:border-[#163323] text-[#0F2418] text-[11px] font-semibold transition cursor-pointer">
                            + Ada PMT Bergizi
                        </button>
                    </div>

                    <textarea id="keterangan" name="keterangan" rows="3"
                        oninput="updateDurationAndPreview()"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F8FAF8] border @error('keterangan') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20"
                        placeholder="Pesan khusus untuk orang tua, misal: Harap membawa buku KIA dan fotokopi Kartu Keluarga si kecil.">{{ old('keterangan') }}</textarea>
                </div>

                <!-- Action Footer Buttons -->
                <div class="flex items-center justify-end gap-3 pt-5 border-t border-[#E2EBE5]">
                    <a href="{{ route('jadwal.index') }}" 
                        class="px-5 py-2.5 rounded-2xl border border-[#CBD5E1] text-[#475569] text-xs font-bold hover:bg-gray-100 hover:text-[#0F2418] transition">
                        Batal
                    </a>
                    <button type="submit" id="btnSubmitJadwal"
                        class="px-7 py-3 rounded-2xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-md flex items-center gap-2 cursor-pointer">
                        <span>Simpan Agenda Jadwal</span>
                        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Live Preview & Panduan Kader (4-5 Kolom di Layar Lebar) -->
        <div class="lg:col-span-5 xl:col-span-4 space-y-6">

            <!-- 1. Live Interactive Preview Card (Tampilan Nyata untuk Orang Tua) -->
            <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/25 border-t-4 border-t-[#163323] shadow-md space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2EBE5]">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A] animate-ping"></span>
                        <span class="text-[11px] font-black uppercase tracking-wider text-[#166534]">Live Preview Undangan</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/15">
                        TERJADWAL
                    </span>
                </div>

                <!-- Preview Content Box -->
                <div class="space-y-3">
                    <div>
                        <div class="text-[10px] font-bold text-[#64748B] uppercase tracking-wider mb-1" id="previewPosyandu">
                            {{ auth()->user()->posyandu->nama_posyandu ?? 'Posyandu Lentera Cilik' }}
                        </div>
                        <h3 class="font-extrabold text-base text-[#0F2418] leading-snug" id="previewTema">
                            Penimbangan Rutin Bulanan & Pemantauan KMS
                        </h3>
                    </div>

                    <!-- Meta Grid (Tanggal, Jam, Lokasi) -->
                    <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] space-y-2.5 text-xs">
                        <div class="flex items-center gap-2.5 text-[#1E293B]">
                            <span class="w-7 h-7 rounded-lg bg-[#EDFBD3] text-[#166534] flex items-center justify-center font-bold text-xs flex-shrink-0">
                                📅
                            </span>
                            <div>
                                <span class="text-[10px] text-[#64748B] block font-medium">Hari & Tanggal</span>
                                <span class="font-bold text-[#0F2418]" id="previewTanggal">
                                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 text-[#1E293B]">
                            <span class="w-7 h-7 rounded-lg bg-[#EDFBD3] text-[#166534] flex items-center justify-center font-bold text-xs flex-shrink-0">
                                ⏰
                            </span>
                            <div>
                                <span class="text-[10px] text-[#64748B] block font-medium">Waktu Operasional</span>
                                <span class="font-bold text-[#0F2418]" id="previewWaktu">
                                    08:00 - 11:30 WIB
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 text-[#1E293B]">
                            <span class="w-7 h-7 rounded-lg bg-[#EDFBD3] text-[#166534] flex items-center justify-center font-bold text-xs flex-shrink-0">
                                📍
                            </span>
                            <div>
                                <span class="text-[10px] text-[#64748B] block font-medium">Lokasi Kegiatan</span>
                                <span class="font-bold text-[#0F2418] break-words" id="previewLokasi">
                                    Gedung Posyandu / Balai Warga
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Box Keterangan / Pengumuman -->
                    <div class="p-3.5 rounded-2xl bg-[#EDFBD3]/60 border border-[#163323]/20">
                        <div class="flex items-center gap-1.5 text-[10px] font-bold text-[#166534] uppercase tracking-wider mb-1">
                            <span>📢</span>
                            <span>Pesan Khusus Orang Tua</span>
                        </div>
                        <p class="text-xs text-[#0F2418] font-medium leading-relaxed" id="previewKeterangan">
                            Harap membawa buku KIA dan fotokopi KK si kecil.
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#E2EBE5] flex items-center justify-between text-[11px] text-[#64748B]">
                    <span>🎯 Penerima: Seluruh Orang Tua Binaan</span>
                    <span class="font-bold text-[#166534]">Otomatis Sync</span>
                </div>
            </div>

            <!-- 2. Panduan Kesiapan Meja Posyandu (Standar Integrasi Layanan Primer) -->
            <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/25 shadow-xs space-y-4">
                <!-- Header -->
                <div class="flex items-center justify-between pb-3 border-b border-[#E2EBE5]">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center text-base font-bold flex-shrink-0 shadow-2xs">
                            📋
                        </div>
                        <div>
                            <h4 class="font-extrabold text-xs text-[#0F2418] uppercase tracking-wider">Checklist Kesiapan Hari-H</h4>
                            <p class="text-[11px] text-[#64748B]">Standar Pelayanan 5 Meja Posyandu ILP</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#163323] text-[#BAF817] shadow-2xs">
                        5 Meja
                    </span>
                </div>

                <!-- 5 Meja Steps List -->
                <div class="space-y-2.5">
                    <!-- Meja 1 -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] hover:border-[#163323]/40 hover:bg-[#F3F7F4] transition flex items-start gap-3">
                        <div class="w-16 py-1 rounded-xl bg-[#163323] text-[#BAF817] font-black text-[11px] text-center whitespace-nowrap flex-shrink-0 shadow-2xs">
                            Meja 1
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <span class="font-bold text-xs text-[#0F2418] truncate">Pendaftaran & Presensi</span>
                                <span class="text-[10px] font-semibold text-[#166534] bg-[#EDFBD3] px-2 py-0.5 rounded-full flex-shrink-0">Alur 1</span>
                            </div>
                            <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                Buku register kohort balita & kartu nomor antrean.
                            </p>
                        </div>
                    </div>

                    <!-- Meja 2 -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] hover:border-[#163323]/40 hover:bg-[#F3F7F4] transition flex items-start gap-3">
                        <div class="w-16 py-1 rounded-xl bg-[#163323] text-[#BAF817] font-black text-[11px] text-center whitespace-nowrap flex-shrink-0 shadow-2xs">
                            Meja 2
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <span class="font-bold text-xs text-[#0F2418] truncate">Penimbangan & Pengukuran</span>
                                <span class="text-[10px] font-semibold text-[#166534] bg-[#EDFBD3] px-2 py-0.5 rounded-full flex-shrink-0">Alur 2</span>
                            </div>
                            <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                Dacin/timbangan digital titik nol, infantometer & stadiometer.
                            </p>
                        </div>
                    </div>

                    <!-- Meja 3 -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] hover:border-[#163323]/40 hover:bg-[#F3F7F4] transition flex items-start gap-3">
                        <div class="w-16 py-1 rounded-xl bg-[#163323] text-[#BAF817] font-black text-[11px] text-center whitespace-nowrap flex-shrink-0 shadow-2xs">
                            Meja 3
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <span class="font-bold text-xs text-[#0F2418] truncate">Pencatatan Buku KIA & Sistem</span>
                                <span class="text-[10px] font-semibold text-[#166534] bg-[#EDFBD3] px-2 py-0.5 rounded-full flex-shrink-0">Alur 3</span>
                            </div>
                            <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                Plotting kurva KMS fisik & input data di sistem Lentera Cilik.
                            </p>
                        </div>
                    </div>

                    <!-- Meja 4 -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] hover:border-[#163323]/40 hover:bg-[#F3F7F4] transition flex items-start gap-3">
                        <div class="w-16 py-1 rounded-xl bg-[#163323] text-[#BAF817] font-black text-[11px] text-center whitespace-nowrap flex-shrink-0 shadow-2xs">
                            Meja 4
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <span class="font-bold text-xs text-[#0F2418] truncate">Penyuluhan Gizi & PMT</span>
                                <span class="text-[10px] font-semibold text-[#166534] bg-[#EDFBD3] px-2 py-0.5 rounded-full flex-shrink-0">Alur 4</span>
                            </div>
                            <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                Konseling ASI/MP-ASI sehat & pembagian PMT pangan lokal.
                            </p>
                        </div>
                    </div>

                    <!-- Meja 5 -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] hover:border-[#163323]/40 hover:bg-[#F3F7F4] transition flex items-start gap-3">
                        <div class="w-16 py-1 rounded-xl bg-[#163323] text-[#BAF817] font-black text-[11px] text-center whitespace-nowrap flex-shrink-0 shadow-2xs">
                            Meja 5
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <span class="font-bold text-xs text-[#0F2418] truncate">Pelayanan & Rujukan</span>
                                <span class="text-[10px] font-semibold text-[#166534] bg-[#EDFBD3] px-2 py-0.5 rounded-full flex-shrink-0">Alur 5</span>
                            </div>
                            <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                Vaksin carrier 2-8°C, Vitamin A, dan rujukan jika tanda 2T.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tips Kader Koordinasi Box -->
                <div class="p-3.5 rounded-2xl bg-[#EDFBD3]/70 border border-[#163323]/20 flex items-start gap-2.5 text-xs text-[#0F2418]">
                    <div class="w-6 h-6 rounded-lg bg-[#163323] text-[#BAF817] flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">
                        💡
                    </div>
                    <div class="text-[11px] leading-relaxed">
                        <strong class="text-[#166534]">Tips Koordinasi Kader:</strong> Bagikan pengumuman jadwal kegiatan ke grup WhatsApp warga minimal <strong>H-3</strong> agar kehadiran balita maksimal.
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
    // Format date YYYY-MM-DD into readable Indonesian date
    function formatIndoDate(dateStr) {
        if (!dateStr) return '-';
        const parts = dateStr.split('-');
        if (parts.length !== 3) return dateStr;
        const year = parseInt(parts[0]);
        const month = parseInt(parts[1]) - 1;
        const day = parseInt(parts[2]);
        const d = new Date(year, month, day);
        if (isNaN(d.getTime())) return dateStr;
        
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return `${days[d.getDay()]}, ${day} ${months[month]} ${year}`;
    }

    // Live update function for preview card and duration
    function updateDurationAndPreview() {
        // 1. Tema Kegiatan
        const temaInput = document.getElementById('tema_kegiatan');
        const previewTema = document.getElementById('previewTema');
        if (temaInput && previewTema) {
            previewTema.textContent = temaInput.value.trim() || 'Penimbangan Rutin Bulanan & Pemantauan KMS';
        }

        // 2. Tanggal Pelaksanaan
        const tglInput = document.getElementById('tanggal_pelaksanaan');
        const previewTanggal = document.getElementById('previewTanggal');
        if (tglInput && previewTanggal) {
            previewTanggal.textContent = formatIndoDate(tglInput.value);
        }

        // 3. Jam & Durasi
        const jmInput = document.getElementById('jam_mulai');
        const jsInput = document.getElementById('jam_selesai');
        const previewWaktu = document.getElementById('previewWaktu');
        const durasiEl = document.getElementById('durasiKeterangan');

        const jm = jmInput ? jmInput.value : '';
        const js = jsInput ? jsInput.value : '';

        if (previewWaktu) {
            if (jm && js) {
                previewWaktu.textContent = `${jm} - ${js} WIB`;
            } else if (jm) {
                previewWaktu.textContent = `Mulai ${jm} WIB`;
            } else {
                previewWaktu.textContent = '08:00 - 11:30 WIB';
            }
        }

        if (durasiEl && jm && js) {
            const [h1, m1] = jm.split(':').map(Number);
            const [h2, m2] = js.split(':').map(Number);
            const totalMinutes = (h2 * 60 + m2) - (h1 * 60 + m1);

            if (totalMinutes > 0) {
                const hours = Math.floor(totalMinutes / 60);
                const mins = totalMinutes % 60;
                let text = '⏱️ Estimasi Durasi: ';
                if (hours > 0) text += `${hours} Jam `;
                if (mins > 0) text += `${mins} Menit `;
                text += `(${jm} s/d ${js} WIB)`;
                durasiEl.innerHTML = `<span class="text-[#166534] font-semibold">${text}</span><span class="text-[10px] text-[#64748B] font-semibold">Waktu Indonesia Barat</span>`;
            } else {
                durasiEl.innerHTML = `<span class="text-[#DC2626] font-semibold">⚠️ Jam selesai (${js}) harus lebih lambat dari jam mulai (${jm})</span><span class="text-[10px] text-[#DC2626] font-bold">Periksa Kembali</span>`;
            }
        }

        // 4. Lokasi
        const lokInput = document.getElementById('lokasi');
        const previewLokasi = document.getElementById('previewLokasi');
        if (lokInput && previewLokasi) {
            previewLokasi.textContent = lokInput.value.trim() || 'Gedung Posyandu / Balai Warga';
        }

        // 5. Keterangan
        const ketInput = document.getElementById('keterangan');
        const previewKeterangan = document.getElementById('previewKeterangan');
        if (ketInput && previewKeterangan) {
            previewKeterangan.textContent = ketInput.value.trim() || 'Harap membawa buku KIA dan fotokopi KK si kecil.';
        }
    }

    // Quick Theme Chip Selector
    function setTema(nama) {
        const el = document.getElementById('tema_kegiatan');
        if (el) {
            el.value = nama;
            updateDurationAndPreview();
            el.focus();
        }
    }

    // Quick Location Chip Selector
    function setLokasi(lokasi) {
        const el = document.getElementById('lokasi');
        if (el) {
            el.value = lokasi;
            updateDurationAndPreview();
            el.focus();
        }
    }

    // Quick Append Template to Keterangan
    function appendKeterangan(teks) {
        const el = document.getElementById('keterangan');
        if (el) {
            const current = el.value.trim();
            if (!current) {
                el.value = teks;
            } else if (!current.includes(teks)) {
                el.value = current.endsWith('.') ? `${current} ${teks}.` : `${current}. ${teks}.`;
            }
            updateDurationAndPreview();
            el.focus();
        }
    }

    // Admin Posyandu Selector Sync
    function onPosyanduChange(select) {
        const opt = select.options[select.selectedIndex];
        const previewPosyandu = document.getElementById('previewPosyandu');
        if (opt && opt.dataset.nama && previewPosyandu) {
            previewPosyandu.textContent = opt.dataset.nama;
        }
    }

    // Initialize on DOM load
    document.addEventListener('DOMContentLoaded', function() {
        updateDurationAndPreview();

        // Submit form animation
        const form = document.getElementById('formJadwal');
        if (form) {
            form.addEventListener('submit', function() {
                const btn = document.getElementById('btnSubmitJadwal');
                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('opacity-75', 'cursor-not-allowed');
                    btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Menyimpan Agenda...</span>`;
                }
            });
        }
    });
</script>
@endsection
