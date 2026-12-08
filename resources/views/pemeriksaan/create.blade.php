{{-- Form Catat Pemeriksaan Antropometri | Ditampilkan oleh PemeriksaanController::create() | Hitung Z-score (AntropometriService) & simpan ke tabel 'pemeriksaan' di PemeriksaanController::store() --}}
@extends('layouts.app')

@section('title', 'Catat Pemeriksaan Antropometri')
@section('header_title', 'Catat Pemeriksaan & Tumbuh Kembang')
@section('header_subtitle', 'Alur Meja 2 & 3 Posyandu: Input pengukuran fisik, estimasi Z-score WHO, dan intervensi gizi.')

@section('topbar_actions')
<a href="{{ route('balita.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold hover:bg-[#F8FAF8] transition shadow-xs">
    <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    <span>Kembali ke Data Balita</span>
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <a href="{{ route('balita.index') }}" class="hover:text-[#0F2418] font-medium transition">Data Balita</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418]">Catat Pemeriksaan Fisik</span>
    </nav>

    <!-- Validation Error Alert Container -->
    @if (isset($errors) && $errors->any())
        <div class="p-5 rounded-3xl bg-[#FEE2E2] border border-[#FCA5A5] text-[#991B1B] shadow-xs">
            <div class="flex items-center gap-2.5 font-bold text-sm mb-2">
                <svg class="w-5 h-5 text-[#DC2626] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Mohon Periksa Kembali Isian Formulir:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1 ml-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-[#163323]/25 shadow-md">
        <form id="formPemeriksaan" action="{{ route('pemeriksaan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Info Petugas Pemeriksa yang Sedang Aktif -->
            <div class="p-4 rounded-2xl bg-[#EDFBD3]/70 border border-[#163323]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-xs">
                        ✓
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-[#166534] font-black uppercase tracking-wider block">Kader Pemeriksa Aktif</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#163323] text-white">Meja 2 & 3</span>
                        </div>
                        <h4 class="font-extrabold text-sm text-[#0F2418]">{{ auth()->user()->name }} (Anda)</h4>
                        <p class="text-[11px] text-[#475569] mt-0.5">Hasil penimbangan dan pengukuran fisik ini akan otomatis tercatat resmi atas nama Anda.</p>
                    </div>
                </div>
                @if(auth()->user()->posyandu)
                    <div class="text-left sm:text-right flex-shrink-0">
                        <span class="text-[10px] uppercase font-bold text-[#64748B] block">Unit Pelayanan</span>
                        <span class="text-xs font-bold text-[#0F2418]">{{ auth()->user()->posyandu->nama_posyandu }}</span>
                    </div>
                @endif
            </div>

            <!-- 1. PILIH BALITA -->
            <div>
                <label for="balita_id" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2">
                    1. Pilih Balita yang Diperiksa <span class="text-[#DC2626]">*</span>
                </label>
                <div class="relative">
                    <select name="balita_id" id="balita_id" required onchange="onBalitaSelected()"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAF8] border @error('balita_id') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323] focus:ring-2 focus:ring-[#163323]/20">
                        <option value="">-- Ketik / Pilih Nama Balita --</option>
                        @foreach($balitaList as $b)
                            <option value="{{ $b->id }}" 
                                    data-nama="{{ $b->nama_lengkap }}"
                                    data-jk="{{ $b->jenis_kelamin }}"
                                    data-jk-label="{{ $b->jenis_kelamin_label }}"
                                    data-usia-bulan="{{ $b->usia_bulan }}"
                                    data-usia-label="{{ $b->usia_formatted }}"
                                    data-tgl-lahir="{{ $b->tanggal_lahir->format('Y-m-d') }}"
                                    data-posyandu="{{ $b->posyandu?->nama_posyandu ?? 'Posyandu Terpadu' }}"
                                    data-nik="{{ $b->nik ?? 'Belum ada NIK' }}"
                                    {{ (old('balita_id') == $b->id || (isset($selectedBalita) && $selectedBalita->id == $b->id)) ? 'selected' : '' }}>
                                {{ $b->nama_lengkap }} ({{ $b->jenis_kelamin_label }}, Usia: {{ $b->usia_formatted }}) — Posyandu: {{ $b->posyandu?->nama_posyandu }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('balita_id')
                    <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                @enderror

                <!-- Dynamic Child Profile Info Banner -->
                <div id="childInfoBox" class="mt-3 p-4 rounded-2xl bg-[#F8FAF8] border border-[#E2EBE5] hidden transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div id="childAvatar" class="w-12 h-12 rounded-2xl bg-[#163323] text-[#BAF817] font-extrabold text-lg flex items-center justify-center flex-shrink-0 shadow-xs">
                                ?
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 id="childNama" class="font-bold text-sm text-[#0F2418]">Nama Balita</h4>
                                    <span id="childBadgeJk" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EDFBD3] text-[#0F2418]">L/P</span>
                                </div>
                                <p id="childMeta" class="text-xs text-[#475569] mt-0.5">NIK: - • Posyandu: -</p>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">Usia Saat Ini</span>
                            <strong id="childUsia" class="text-xs text-[#0F2418] font-extrabold">-</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. WAKTU & METODE PENGUKURAN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-[#E2EBE5]">
                <div>
                    <label for="tanggal_pemeriksaan" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-1.5">
                        Tanggal Pemeriksaan <span class="text-[#DC2626]">*</span>
                    </label>
                    <input type="date" id="tanggal_pemeriksaan" name="tanggal_pemeriksaan" 
                           value="{{ old('tanggal_pemeriksaan', date('Y-m-d')) }}" 
                           max="{{ date('Y-m-d') }}" required onchange="hitungPreviewZScore()"
                           class="w-full px-4 py-2.5 rounded-2xl bg-[#F8FAF8] border @error('tanggal_pemeriksaan') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323]">
                    @error('tanggal_pemeriksaan')
                        <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="cara_pengukuran_tinggi" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-1.5">
                        Posisi Pengukuran Tinggi / Panjang <span class="text-[#DC2626]">*</span>
                    </label>
                    <select name="cara_pengukuran_tinggi" id="cara_pengukuran_tinggi" required onchange="hitungPreviewZScore()"
                            class="w-full px-4 py-2.5 rounded-2xl bg-[#F8FAF8] border @error('cara_pengukuran_tinggi') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323]">
                        <option value="terlentang" {{ old('cara_pengukuran_tinggi') == 'terlentang' ? 'selected' : '' }}>
                            Telentang / Panjang Badan (Standar Usia &lt; 24 Bulan)
                        </option>
                        <option value="berdiri" {{ old('cara_pengukuran_tinggi') == 'berdiri' ? 'selected' : '' }}>
                            Berdiri / Tinggi Badan (Standar Usia &ge; 24 Bulan)
                        </option>
                    </select>
                    <span id="caraUkurHint" class="text-[10px] text-[#475569] mt-1 block">
                        💡 Anak &lt; 24 bln diukur telentang dengan infantometer.
                    </span>
                    @error('cara_pengukuran_tinggi')
                        <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- 3. HASIL UKUR ANTROPOMETRI (MEJA 2) -->
            <div class="bg-[#F8FAF8] p-5 sm:p-6 rounded-3xl border border-[#E2EBE5] space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block">Meja 2 Posyandu</span>
                        <h4 class="font-extrabold text-sm text-[#0F2418]">Hasil Ukur Fisik & Antropometri</h4>
                    </div>
                    <span class="text-[10px] text-[#475569]">Mendukung input titik/koma (misal: 10,25)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Berat Badan -->
                    <div>
                        <label for="berat_badan" class="block text-xs font-bold text-[#0F2418] mb-1">
                            Berat Badan (kg) <span class="text-[#DC2626]">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" inputmode="decimal" id="berat_badan" name="berat_badan" 
                                   value="{{ old('berat_badan') }}" required oninput="hitungPreviewZScore()"
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-white border @error('berat_badan') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-extrabold focus:outline-none focus:border-[#163323]"
                                   placeholder="Contoh: 10.25">
                            <span class="absolute right-3.5 top-2.5 text-xs text-[#475569] font-bold">kg</span>
                        </div>
                        @error('berat_badan')
                            <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tinggi / Panjang Badan -->
                    <div>
                        <label for="tinggi_badan" class="block text-xs font-bold text-[#0F2418] mb-1">
                            Panjang / Tinggi (cm) <span class="text-[#DC2626]">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" inputmode="decimal" id="tinggi_badan" name="tinggi_badan" 
                                   value="{{ old('tinggi_badan') }}" required oninput="hitungPreviewZScore()"
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-white border @error('tinggi_badan') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-extrabold focus:outline-none focus:border-[#163323]"
                                   placeholder="Contoh: 82.5">
                            <span class="absolute right-3.5 top-2.5 text-xs text-[#475569] font-bold">cm</span>
                        </div>
                        @error('tinggi_badan')
                            <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Lingkar Kepala -->
                    <div>
                        <label for="lingkar_kepala" class="block text-xs font-semibold text-[#334155] mb-1">
                            Lingkar Kepala (cm)
                        </label>
                        <div class="relative">
                            <input type="text" inputmode="decimal" id="lingkar_kepala" name="lingkar_kepala" 
                                   value="{{ old('lingkar_kepala') }}"
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-white border @error('lingkar_kepala') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323]"
                                   placeholder="Contoh: 44.0">
                            <span class="absolute right-3.5 top-2.5 text-xs text-[#475569] font-bold">cm</span>
                        </div>
                        @error('lingkar_kepala')
                            <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- LiLA -->
                    <div>
                        <label for="lingkar_lengan_atas" class="block text-xs font-semibold text-[#334155] mb-1">
                            LiLA (cm)
                        </label>
                        <div class="relative">
                            <input type="text" inputmode="decimal" id="lingkar_lengan_atas" name="lingkar_lengan_atas" 
                                   value="{{ old('lingkar_lengan_atas') }}"
                                   class="w-full px-3.5 py-2.5 rounded-2xl bg-white border @error('lingkar_lengan_atas') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs font-semibold focus:outline-none focus:border-[#163323]"
                                   placeholder="Contoh: 14.5">
                            <span class="absolute right-3.5 top-2.5 text-xs text-[#475569] font-bold">cm</span>
                        </div>
                        @error('lingkar_lengan_atas')
                            <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- LIVE ESTIMASI STATUS GIZI PREVIEW BOX -->
                <div id="liveStatusPreview" class="p-4 rounded-2xl bg-white border-2 border-[#163323]/25 border-l-4 border-l-[#BAF817] shadow-xs space-y-2.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-[#0F2418] flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#BAF817] animate-pulse"></span>
                            Pratinjau Otomatis Z-Score Kemenkes RI:
                        </span>
                        <span id="prevOverall" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#0F2418] border border-[#163323]/20">
                            Menunggu Input Ukur
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs pt-1">
                        <div class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20">
                            <span class="text-[10px] text-[#475569] font-bold block">BB/U (Berat/Usia)</span>
                            <span id="prevBbU" class="font-black text-[#0F2418] text-xs">-</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20">
                            <span class="text-[10px] text-[#475569] font-bold block">TB/U (Deteksi Stunting)</span>
                            <span id="prevTbU" class="font-black text-[#0F2418] text-xs">-</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20">
                            <span class="text-[10px] text-[#475569] font-bold block">BB/TB (Status Wasting)</span>
                            <span id="prevBbTb" class="font-black text-[#0F2418] text-xs">-</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. INTERVENSI, VITAMIN & SUPLEMEN (MEJA 4 & 5) -->
            <div class="pt-2 border-t border-[#E2EBE5] space-y-4">
                <div>
                    <span class="text-[10px] uppercase font-bold text-[#166534] block">Meja 4 & 5 Posyandu</span>
                    <h4 class="font-extrabold text-sm text-[#0F2418]">Intervensi Gizi & Vitamin</h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Vitamin A -->
                    <div>
                        <label for="pemberian_vitamin_a" class="block text-xs font-semibold text-[#334155] mb-1">
                            Kapsul Vitamin A
                        </label>
                        <select name="pemberian_vitamin_a" id="pemberian_vitamin_a" 
                                class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs font-medium focus:outline-none focus:border-[#163323]">
                            <option value="tidak" {{ old('pemberian_vitamin_a') == 'tidak' ? 'selected' : '' }}>Tidak Diberikan</option>
                            <option value="biru" {{ old('pemberian_vitamin_a') == 'biru' ? 'selected' : '' }}>Kapsul Biru (Bayi 6-11 Bulan)</option>
                            <option value="merah" {{ old('pemberian_vitamin_a') == 'merah' ? 'selected' : '' }}>Kapsul Merah (Anak 12-59 Bulan)</option>
                        </select>
                    </div>

                    <!-- Obat Cacing -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2EBE5] flex items-center gap-3">
                        <input type="checkbox" id="pemberian_obat_cacing" name="pemberian_obat_cacing" value="1" 
                               {{ old('pemberian_obat_cacing') ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-[#0F2418] focus:ring-[#163323]">
                        <div>
                            <label for="pemberian_obat_cacing" class="text-xs font-bold text-[#0F2418] block cursor-pointer">Obat Cacing</label>
                            <span class="text-[10px] text-[#475569]">Dosis 6 bulan sekali</span>
                        </div>
                    </div>

                    <!-- PMT -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2EBE5] flex items-center gap-3">
                        <input type="checkbox" id="pemberian_pmt" name="pemberian_pmt" value="1" 
                               {{ old('pemberian_pmt') ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-[#0F2418] focus:ring-[#163323]">
                        <div>
                            <label for="pemberian_pmt" class="text-xs font-bold text-[#0F2418] block cursor-pointer">PMT Tambahan</label>
                            <span class="text-[10px] text-[#475569]">Makanan padat gizi</span>
                        </div>
                    </div>

                    <!-- ASI Eksklusif -->
                    <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-[#E2EBE5] flex items-center gap-3">
                        <input type="checkbox" id="asi_eksklusif" name="asi_eksklusif" value="1" 
                               {{ old('asi_eksklusif') ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-[#0F2418] focus:ring-[#163323]">
                        <div>
                            <label for="asi_eksklusif" class="text-xs font-bold text-[#0F2418] block cursor-pointer">ASI Eksklusif</label>
                            <span class="text-[10px] text-[#475569]">Untuk usia 0-6 bulan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. CATATAN KADER -->
            <div class="pt-2 border-t border-[#E2EBE5]">
                <label for="catatan_kader" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-1.5">
                    Catatan Perkembangan / Konseling Kader
                </label>
                <textarea id="catatan_kader" name="catatan_kader" rows="3"
                          class="w-full px-4 py-3 rounded-2xl bg-[#F8FAF8] border @error('catatan_kader') border-[#DC2626] @else border-[#CBD5E1] @enderror text-[#1E293B] text-xs focus:outline-none focus:border-[#163323]"
                          placeholder="Contoh: Ananda aktif dan sehat. Nafsu makan baik. Disarankan ibu memberikan variasi lauk protein hewani telur dan ikan kembung.">{{ old('catatan_kader') }}</textarea>
                @error('catatan_kader')
                    <span class="text-[11px] text-[#DC2626] font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- 6. DOKUMENTASI KEGIATAN PENIMBANGAN / ANTROPOMETRI (BUKTI OTENTIK) -->
            <div class="pt-2 border-t border-[#E2EBE5] space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#166534] block">Bukti Fisik Pelayanan (Evidence-Based)</span>
                        <h4 class="font-extrabold text-sm text-[#0F2418]">Foto Dokumentasi Penimbangan & Pengukuran</h4>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-[#EDFBD3] text-[#0F2418]">Opsional / Sangat Disarankan</span>
                </div>

                <div class="bg-[#F8FAF8] p-4 rounded-2xl border border-[#CBD5E1]/60 flex flex-col sm:flex-row items-center gap-4">
                    <div class="relative w-24 h-24 rounded-2xl bg-[#EDFBD3] border-2 border-dashed border-[#BAF817] flex items-center justify-center overflow-hidden flex-shrink-0 shadow-xs">
                        <img id="previewDokumentasi" src="#" alt="Preview Dokumentasi" class="w-full h-full object-cover hidden">
                        <div id="placeholderDokumentasi" class="text-center p-2">
                            <svg class="w-7 h-7 mx-auto text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-[9px] text-[#475569] block mt-1 font-semibold">Foto Timbang</span>
                        </div>
                    </div>
                    <div class="flex-1 text-center sm:text-left">
                        <label for="foto_dokumentasi" class="block text-xs font-bold text-[#0F2418] mb-1">Unggah Foto Saat Balita Ditimbang / Diukur</label>
                        <p class="text-[11px] text-[#475569] mb-2 leading-relaxed">
                            Ambil foto balita saat berada di timbangan digital/dacin atau infantometer sebagai bukti audit fisik pelaksanaan posyandu (Maks. 3MB, format JPG/PNG/WEBP).
                        </p>
                        <input type="file" id="foto_dokumentasi" name="foto_dokumentasi" accept="image/*" onchange="previewDokumentasiFoto(this)"
                            class="text-xs text-[#475569] file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#163323] file:text-white hover:file:bg-[#102419] cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- 7. SUBMIT BUTTONS -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-5 border-t border-[#E2EBE5]">
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-3 rounded-2xl border border-[#CBD5E1] text-[#334155] text-xs font-bold hover:bg-[#F8FAF8] transition text-center">
                    Batal
                </a>

                <button type="submit" id="btnSubmitPemeriksaan"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-[#163323] text-white text-xs font-extrabold hover:bg-[#102419] transition shadow-lg flex items-center justify-center gap-2 group cursor-pointer">
                    <svg class="w-4 h-4 text-[#BAF817] group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan & Hitung Status Gizi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- CLIENT JAVASCRIPT: DYNAMIC CHILD SELECTOR & LIVE Z-SCORE CALCULATOR -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        onBalitaSelected();
        hitungPreviewZScore();
    });

    function onBalitaSelected() {
        const select = document.getElementById('balita_id');
        const opt = select.options[select.selectedIndex];
        const infoBox = document.getElementById('childInfoBox');

        if (!opt || !opt.value) {
            infoBox.classList.add('hidden');
            return;
        }

        infoBox.classList.remove('hidden');
        const nama = opt.getAttribute('data-nama') || '-';
        const jk = opt.getAttribute('data-jk') || 'L';
        const jkLabel = opt.getAttribute('data-jk-label') || '-';
        const usiaBulan = parseInt(opt.getAttribute('data-usia-bulan')) || 0;
        const usiaLabel = opt.getAttribute('data-usia-label') || '-';
        const nik = opt.getAttribute('data-nik') || '-';
        const posyandu = opt.getAttribute('data-posyandu') || '-';

        document.getElementById('childAvatar').textContent = nama.charAt(0).toUpperCase();
        document.getElementById('childNama').textContent = nama;
        document.getElementById('childBadgeJk').textContent = jkLabel;
        document.getElementById('childMeta').textContent = `NIK: ${nik} • ${posyandu}`;
        document.getElementById('childUsia').textContent = usiaLabel;

        // Auto recommend measurement method
        const caraUkur = document.getElementById('cara_pengukuran_tinggi');
        if (usiaBulan < 24) {
            caraUkur.value = 'terlentang';
            document.getElementById('caraUkurHint').textContent = '💡 Usia < 24 bulan: Standar pengukuran panjang badan posisi telentang.';
        } else {
            caraUkur.value = 'berdiri';
            document.getElementById('caraUkurHint').textContent = '💡 Usia ≥ 24 bulan: Standar pengukuran tinggi badan posisi berdiri.';
        }

        // Auto suggest Vitamin A kapsul
        const vitA = document.getElementById('pemberian_vitamin_a');
        if (vitA.value === 'tidak') {
            if (usiaBulan >= 6 && usiaBulan < 12) {
                vitA.value = 'biru';
            } else if (usiaBulan >= 12) {
                vitA.value = 'merah';
            }
        }

        hitungPreviewZScore();
    }

    function hitungPreviewZScore() {
        const select = document.getElementById('balita_id');
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;

        const jk = opt.getAttribute('data-jk') || 'L';
        const tglLahirStr = opt.getAttribute('data-tgl-lahir');
        const tglPeriksaStr = document.getElementById('tanggal_pemeriksaan').value;

        let usiaBulan = 0;
        if (tglLahirStr && tglPeriksaStr) {
            const dLahir = new Date(tglLahirStr);
            const dPeriksa = new Date(tglPeriksaStr);
            usiaBulan = Math.max(0, (dPeriksa.getFullYear() - dLahir.getFullYear()) * 12 + (dPeriksa.getMonth() - dLahir.getMonth()));
        }

        const bbStr = document.getElementById('berat_badan').value.replace(',', '.');
        const tbStr = document.getElementById('tinggi_badan').value.replace(',', '.');
        const bb = parseFloat(bbStr) || 0;
        const tb = parseFloat(tbStr) || 0;
        const caraUkur = document.getElementById('cara_pengukuran_tinggi').value;

        if (bb <= 0 || tb <= 0) {
            document.getElementById('prevOverall').textContent = 'Menunggu Input Ukur';
            document.getElementById('prevOverall').className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#0F2418]';
            document.getElementById('prevBbU').textContent = '-';
            document.getElementById('prevTbU').textContent = '-';
            document.getElementById('prevBbTb').textContent = '-';
            return;
        }

        // Koreksi cara ukur
        let tbDisesuaikan = tb;
        if (usiaBulan < 24 && caraUkur === 'berdiri') {
            tbDisesuaikan += 0.7;
        } else if (usiaBulan >= 24 && caraUkur === 'terlentang') {
            tbDisesuaikan -= 0.7;
        }

        // Approksimasi WHO
        const medianBb = jk === 'L' ? (usiaBulan <= 12 ? 3.3 + (usiaBulan * 0.52) : 9.6 + ((usiaBulan - 12) * 0.22)) : (usiaBulan <= 12 ? 3.2 + (usiaBulan * 0.47) : 8.9 + ((usiaBulan - 12) * 0.22));
        const sdBb = 0.45 + (usiaBulan * 0.025);
        const zBbU = (bb - medianBb) / sdBb;

        const medianTb = jk === 'L' ? (usiaBulan <= 12 ? 49.9 + (usiaBulan * 2.15) : 75.7 + ((usiaBulan - 12) * 0.95)) : (usiaBulan <= 12 ? 49.1 + (usiaBulan * 2.07) : 74.0 + ((usiaBulan - 12) * 0.98));
        const sdTb = 1.8 + (usiaBulan * 0.04);
        const zTbU = (tbDisesuaikan - medianTb) / sdTb;

        const zBbTb = zBbU - (zTbU * 0.4);

        // Labels
        let labelBbU = zBbU < -3 ? "BB Sangat Kurang" : (zBbU < -2 ? "BB Kurang" : (zBbU > 1 ? "Risiko Lebih" : "Normal"));
        let labelTbU = zTbU < -3 ? "Sangat Pendek" : (zTbU < -2 ? "Pendek (Stunted)" : "Normal");
        let labelBbTb = zBbTb < -3 ? "Gizi Buruk" : (zBbTb < -2 ? "Gizi Kurang" : (zBbTb > 2 ? "Gizi Lebih" : "Gizi Baik"));

        document.getElementById('prevBbU').textContent = `${labelBbU} (${zBbU >= 0 ? '+' : ''}${zBbU.toFixed(1)} SD)`;
        document.getElementById('prevTbU').textContent = `${labelTbU} (${zTbU >= 0 ? '+' : ''}${zTbU.toFixed(1)} SD)`;
        document.getElementById('prevBbTb').textContent = `${labelBbTb} (${zBbTb >= 0 ? '+' : ''}${zBbTb.toFixed(1)} SD)`;

        const badge = document.getElementById('prevOverall');
        if (zTbU < -2 || zBbTb < -2 || zBbU < -2) {
            badge.textContent = 'Perhatian Khusus';
            badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FEE2E2] text-[#DC2626] border border-[#FECACA]';
        } else {
            badge.textContent = 'Pertumbuhan Optimal';
            badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EDFBD3] text-[#166534] border border-[#BAF817]';
        }
    }

    // Auto-convert comma to dot on decimal inputs for mobile / touch friendliness
    document.addEventListener('DOMContentLoaded', function() {
        ['berat_badan', 'tinggi_badan', 'lingkar_kepala', 'lingkar_lengan_atas'].forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.addEventListener('input', function() {
                    if (this.value.includes(',')) {
                        this.value = this.value.replace(/,/g, '.');
                    }
                });
            }
        });
    });

    // Submit Loading feedback
    document.getElementById('formPemeriksaan').addEventListener('submit', function () {
        const btn = document.getElementById('btnSubmitPemeriksaan');
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Menyimpan & Menghitung Z-Score...</span>`;
    });

    function previewDokumentasiFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('previewDokumentasi');
                const placeholder = document.getElementById('placeholderDokumentasi');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
