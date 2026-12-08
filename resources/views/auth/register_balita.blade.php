{{-- Halaman Daftar Balita Mandiri (Langkah 2) | Proses simpan ke tabel 'balita' & pivot 'balita_orang_tua' di AuthController::registerBalita() --}}
@extends('layouts.auth')

@section('title', 'Langkah 2: Pendaftaran Data Balita')
@section('card_width', 'max-w-2xl')

@section('content')
<!-- Stepper Alur Pendaftaran -->
<div class="mb-6 flex items-center justify-between border-b-2 border-[#163323]/15 pb-4">
    <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-full bg-[#163323] text-[#BAF817] flex items-center justify-center text-xs font-black shadow-xs border border-[#163323]">
            <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div>
            <span class="block text-xs font-bold text-[#0F2418]">Langkah 1 (Selesai)</span>
            <span class="block text-[11px] text-[#166534] font-semibold">Akun Orang Tua</span>
        </div>
    </div>
    <div class="h-0.5 flex-1 bg-[#163323]/20 mx-4"></div>
    <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-full bg-[#BAF817] text-[#163323] flex items-center justify-center text-xs font-black shadow-xs ring-4 ring-[#EDFBD3] border border-[#163323]">2</div>
        <div>
            <span class="block text-xs font-bold text-[#0F2418]">Langkah 2</span>
            <span class="block text-[11px] text-[#475569] font-medium">Data Buah Hati</span>
        </div>
    </div>
</div>

<!-- Header Intro -->
<div class="mb-6">
    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EDFBD3] text-[#163323] text-xs font-bold border-2 border-[#163323]/25 mb-2">
        <svg class="w-3.5 h-3.5 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Langkah Terakhir Onboarding</span>
    </div>
    <h2 class="text-xl sm:text-2xl font-black text-[#0F2418] tracking-tight">Daftarkan Buah Hati Bunda & Ayah</h2>
    <p class="text-xs sm:text-sm text-[#475569] font-medium mt-1 leading-relaxed">
        Halo <strong>{{ auth()->user()->name }}</strong>! Lengkapi data kelahiran si kecil agar grafik kurva KMS dan pantauan stunting posyandu dapat langsung diakses.
    </p>
</div>

<form id="formRegisterBalita" action="{{ route('register.balita.store') }}" method="POST" enctype="multipart/form-data" novalidate class="space-y-6">
    @csrf

    <!-- Bagian 1: Posyandu & Hubungan -->
    <div class="border-b-2 border-[#163323]/15 pb-5">
        <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#BAF817]"></span>
            <span>1. Unit Posyandu & Hubungan Keluarga</span>
        </h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="posyandu_id" class="block text-xs font-bold text-[#0F2418] mb-1">
                    Pilih Posyandu Terdekat <span class="text-red-500">*</span>
                </label>
                <select name="posyandu_id" id="posyandu_id" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border-2 @error('posyandu_id') border-red-500 ring-2 ring-red-200 @else border-[#163323]/25 @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition">
                    <option value="">-- Pilih Posyandu Domisili --</option>
                    @foreach($posyanduList as $pos)
                        <option value="{{ $pos->id }}" {{ (old('posyandu_id') == $pos->id || count($posyanduList) === 1) ? 'selected' : '' }}>
                            {{ $pos->nama_posyandu }} (Kel. {{ $pos->kelurahan_desa }})
                        </option>
                    @endforeach
                </select>
                @error('posyandu_id')
                    <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                @else
                    <p class="text-[11px] text-[#64748B] mt-1">Sesi penimbangan dan imunisasi balita akan terhubung ke posyandu ini.</p>
                @enderror
            </div>

            <div>
                <label for="hubungan" class="block text-xs font-bold text-[#0F2418] mb-1">
                    Hubungan Anda dengan Anak <span class="text-red-500">*</span>
                </label>
                <select name="hubungan" id="hubungan" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border-2 @error('hubungan') border-red-500 ring-2 ring-red-200 @else border-[#163323]/25 @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition">
                    <option value="ibu_kandung" {{ old('hubungan', 'ibu_kandung') == 'ibu_kandung' ? 'selected' : '' }}>Ibu Kandung</option>
                    <option value="ayah_kandung" {{ old('hubungan') == 'ayah_kandung' ? 'selected' : '' }}>Ayah Kandung</option>
                    <option value="wali" {{ old('hubungan') == 'wali' ? 'selected' : '' }}>Wali / Keluarga Lainnya</option>
                </select>
                @error('hubungan')
                    <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Bagian 2: Identitas Balita -->
    <div class="border-b-2 border-[#163323]/15 pb-5">
        <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#BAF817]"></span>
            <span>2. Identitas Diri Si Kecil</span>
        </h3>

        <div class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama_lengkap" class="block text-xs font-bold text-[#0F2418] mb-1">
                        Nama Lengkap Anak <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border-2 @error('nama_lengkap') border-red-500 ring-2 ring-red-200 @else border-[#163323]/25 @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Contoh: Muhammad Rayyan Al-Ghifari">
                    @error('nama_lengkap')
                        <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_panggilan" class="block text-xs font-bold text-[#0F2418] mb-1">Nama Panggilan</label>
                    <input type="text" id="nama_panggilan" name="nama_panggilan" value="{{ old('nama_panggilan') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Contoh: Rayyan">
                    @error('nama_panggilan')
                        <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0F2418] mb-1">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border-2 border-[#163323]/25 bg-[#F8FAF8] cursor-pointer hover:border-[#163323] transition text-xs font-semibold text-[#0F2418]">
                            <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin', 'L') == 'L' ? 'checked' : '' }} class="text-[#163323] focus:ring-[#163323]">
                            <span>👦 Laki-laki</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border-2 border-[#163323]/25 bg-[#F8FAF8] cursor-pointer hover:border-[#163323] transition text-xs font-semibold text-[#0F2418]">
                            <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }} class="text-[#163323] focus:ring-[#163323]">
                            <span>👧 Perempuan</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="nik" class="block text-xs font-bold text-[#0F2418] mb-1">NIK Balita (16 digit angka)</label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border-2 @error('nik') border-red-500 ring-2 ring-red-200 @else border-[#163323]/25 @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Opsional (bisa diisi nanti jika belum terbit)">
                    @error('nik')
                        <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="tempat_lahir" class="block text-xs font-bold text-[#0F2418] mb-1">
                        Tempat Lahir <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border @error('tempat_lahir') border-red-500 ring-2 ring-red-200 @else border-[#CBD5E1] @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Kota / Kabupaten Lahir">
                    @error('tempat_lahir')
                        <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-xs font-bold text-[#0F2418] mb-1">
                        Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" max="{{ date('Y-m-d') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border @error('tanggal_lahir') border-red-500 ring-2 ring-red-200 @else border-[#CBD5E1] @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition">
                    @error('tanggal_lahir')
                        <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="anak_ke" class="block text-xs font-bold text-[#0F2418] mb-1">Anak Ke-</label>
                    <input type="number" id="anak_ke" name="anak_ke" value="{{ old('anak_ke', 1) }}" min="1" max="20"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="1">
                    @error('anak_ke')
                        <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Upload Foto Profil Buah Hati -->
            <div class="bg-[#F8FAF8] p-4 rounded-2xl border-2 border-[#163323]/25 flex flex-col sm:flex-row items-center gap-4">
                <div class="relative w-16 h-16 rounded-2xl bg-[#EDFBD3] border-2 border-dashed border-[#BAF817] flex items-center justify-center overflow-hidden flex-shrink-0 shadow-xs">
                    <img id="previewFotoBalita" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                    <div id="placeholderFotoBalita" class="text-center p-1">
                        <svg class="w-5 h-5 mx-auto text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-[9px] text-[#163323] block font-bold mt-0.5">Foto Anak</span>
                    </div>
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <label for="foto_profil" class="block text-xs font-bold text-[#0F2418] mb-0.5">Unggah Foto Si Kecil (Opsional)</label>
                    <p class="text-[11px] text-[#64748B] mb-2 font-medium">Format: JPG, PNG, WEBP (maks 3MB). Foto akan dipasang di buku KMS & beranda Bunda.</p>
                    <input type="file" id="foto_profil" name="foto_profil" accept="image/*" onchange="previewBalitaFoto(this)"
                        class="text-xs text-[#475569] file:mr-2 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-black file:bg-[#163323] file:text-[#BAF817] hover:file:bg-[#102419] cursor-pointer">
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian 3: Data Riwayat Kelahiran (KMS Dasar) -->
    <div class="border-b-2 border-[#163323]/15 pb-5">
        <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-3 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#BAF817]"></span>
            <span>3. Data Fisik Saat Lahir (Standar KMS / WHO)</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="berat_badan_lahir" class="block text-xs font-bold text-[#0F2418] mb-1">
                    Berat Lahir (kg) <span class="text-red-500">*</span>
                </label>
                <input type="number" step="any" id="berat_badan_lahir" name="berat_badan_lahir" value="{{ old('berat_badan_lahir') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border @error('berat_badan_lahir') border-red-500 ring-2 ring-red-200 @else border-[#CBD5E1] @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="Contoh: 3.25">
                <span class="text-[10px] text-[#64748B] font-medium">Satuan kilogram (contoh: 3.2)</span>
                @error('berat_badan_lahir')
                    <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="panjang_badan_lahir" class="block text-xs font-bold text-[#0F2418] mb-1">
                    Panjang Lahir (cm) <span class="text-red-500">*</span>
                </label>
                <input type="number" step="any" id="panjang_badan_lahir" name="panjang_badan_lahir" value="{{ old('panjang_badan_lahir') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border @error('panjang_badan_lahir') border-red-500 ring-2 ring-red-200 @else border-[#CBD5E1] @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="Contoh: 49.5">
                <span class="text-[10px] text-[#64748B] font-medium">Satuan centimeter (contoh: 49.5)</span>
                @error('panjang_badan_lahir')
                    <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="lingkar_kepala_lahir" class="block text-xs font-bold text-[#0F2418] mb-1">Lingkar Kepala (cm)</label>
                <input type="number" step="any" id="lingkar_kepala_lahir" name="lingkar_kepala_lahir" value="{{ old('lingkar_kepala_lahir') }}"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border @error('lingkar_kepala_lahir') border-red-500 ring-2 ring-red-200 @else border-[#CBD5E1] @enderror text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="Contoh: 34.0">
                <span class="text-[10px] text-[#64748B] font-medium">Opsional (satuan cm, rata-rata bayi baru lahir 30 - 38 cm)</span>
                @error('lingkar_kepala_lahir')
                    <p class="text-[11px] text-red-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
            <div>
                <label for="golongan_darah" class="block text-xs font-bold text-[#0F2418] mb-1">Golongan Darah</label>
                <select name="golongan_darah" id="golongan_darah"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition">
                    <option value="Tidak Tahu" {{ old('golongan_darah') == 'Tidak Tahu' ? 'selected' : '' }}>Belum Tahu / Tidak Tahu</option>
                    <option value="A" {{ old('golongan_darah') == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ old('golongan_darah') == 'B' ? 'selected' : '' }}>B</option>
                    <option value="AB" {{ old('golongan_darah') == 'AB' ? 'selected' : '' }}>AB</option>
                    <option value="O" {{ old('golongan_darah') == 'O' ? 'selected' : '' }}>O</option>
                </select>
            </div>

            <div class="flex items-center pt-5">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-[#0F2418]">
                    <input type="checkbox" name="memiliki_buku_kia" value="1" {{ old('memiliki_buku_kia', '1') == '1' ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-[#163323] focus:ring-[#163323]">
                    <span>Sudah memiliki buku KIA fisik warna merah muda</span>
                </label>
            </div>
        </div>

        <div class="mt-4">
            <label for="catatan_khusus" class="block text-xs font-bold text-[#0F2418] mb-1">Catatan Tambahan (Opsional)</label>
            <textarea id="catatan_khusus" name="catatan_khusus" rows="2"
                class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                placeholder="Contoh: Riwayat alergi obat/makanan, lahir prematur 36 minggu, dll.">{{ old('catatan_khusus') }}</textarea>
        </div>
    </div>

    <!-- Alert Banner Validasi Client-Side -->
    <div id="formAlertBox" class="hidden p-3.5 rounded-2xl bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-xs flex items-start gap-2.5 font-medium">
        <svg class="w-4 h-4 text-[#DC2626] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div id="formAlertMessage" class="flex-1 font-medium"></div>
    </div>

    <!-- Tombol Aksi -->
    <div class="space-y-3 pt-2">
        <button type="submit" id="btnSubmitBalita"
            class="w-full py-3.5 px-4 rounded-2xl bg-[#BAF817] text-[#163323] font-black text-sm hover:bg-[#a6e210] active:scale-[0.99] transition duration-200 shadow-md flex items-center justify-center gap-2 cursor-pointer border border-[#163323]">
            <span id="btnSubmitText">Simpan & Buka Buku KIA Si Kecil</span>
            <svg id="btnSubmitIcon" class="w-4 h-4 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            <svg id="btnSpinner" class="hidden animate-spin w-4 h-4 text-[#163323]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
        </button>

        <div class="text-center">
            <a href="{{ route('dashboard') }}" 
               class="inline-block text-xs font-semibold text-[#64748B] hover:text-[#0F2418] underline transition py-1">
                Lewati untuk sekarang (Lengkapi nanti di Dashboard) &rarr;
            </a>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formRegisterBalita');
    const alertBox = document.getElementById('formAlertBox');
    const alertMessage = document.getElementById('formAlertMessage');
    const btnSubmit = document.getElementById('btnSubmitBalita');
    const btnText = document.getElementById('btnSubmitText');
    const btnIcon = document.getElementById('btnSubmitIcon');
    const btnSpinner = document.getElementById('btnSpinner');

    // Kolom wajib yang harus terisi
    const requiredFields = [
        { id: 'posyandu_id', label: 'Unit Posyandu Domisili' },
        { id: 'hubungan', label: 'Hubungan Keluarga' },
        { id: 'nama_lengkap', label: 'Nama Lengkap Anak' },
        { id: 'tempat_lahir', label: 'Tempat Lahir' },
        { id: 'tanggal_lahir', label: 'Tanggal Lahir' },
        { id: 'berat_badan_lahir', label: 'Berat Badan Lahir (kg)' },
        { id: 'panjang_badan_lahir', label: 'Panjang Badan Lahir (cm)' },
    ];

    // Otomatis ubah tanda koma (,) menjadi titik (.) pada input desimal
    ['berat_badan_lahir', 'panjang_badan_lahir', 'lingkar_kepala_lahir'].forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('input', function () {
                if (this.value.includes(',')) {
                    this.value = this.value.replace(/,/g, '.');
                }
            });
        }
    });

    // Reset warna border merah saat user mulai mengetik / memilih
    requiredFields.forEach(f => {
        const el = document.getElementById(f.id);
        if (el) {
            el.addEventListener('input', function () {
                this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                if (alertBox && !alertBox.classList.contains('hidden')) {
                    alertBox.classList.add('hidden');
                }
            });
            el.addEventListener('change', function () {
                this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                if (alertBox && !alertBox.classList.contains('hidden')) {
                    alertBox.classList.add('hidden');
                }
            });
        }
    });

    // Validasi interaktif saat tombol ditekan
    form.addEventListener('submit', function (e) {
        let missingFields = [];
        let firstInvalidEl = null;

        requiredFields.forEach(f => {
            const el = document.getElementById(f.id);
            if (!el || !el.value.trim()) {
                missingFields.push(f.label);
                if (el) {
                    el.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                    if (!firstInvalidEl) firstInvalidEl = el;
                }
            } else {
                if (el) {
                    el.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                }
            }
        });

        // Validasi tanggal lahir tidak boleh masa depan
        const tglLahirEl = document.getElementById('tanggal_lahir');
        if (tglLahirEl && tglLahirEl.value) {
            const today = new Date().toISOString().split('T')[0];
            if (tglLahirEl.value > today) {
                missingFields.push('Tanggal lahir tidak boleh di masa mendatang');
                tglLahirEl.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                if (!firstInvalidEl) firstInvalidEl = tglLahirEl;
            }
        }

        // Validasi ukuran file foto (maks 3MB)
        const fotoInput = document.getElementById('foto_profil');
        if (fotoInput && fotoInput.files && fotoInput.files[0]) {
            if (fotoInput.files[0].size > 3 * 1024 * 1024) {
                missingFields.push('Ukuran foto melebihi 3MB (silakan pilih foto yang lebih kecil)');
                fotoInput.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                if (!firstInvalidEl) firstInvalidEl = fotoInput;
            }
        }

        // Jika ada bidang yang belum lengkap
        if (missingFields.length > 0) {
            e.preventDefault();
            e.stopPropagation();

            alertBox.classList.remove('hidden');
            alertMessage.innerHTML = '<strong>Mohon lengkapi bidang berikut:</strong><br>• ' + missingFields.join('<br>• ');

            if (firstInvalidEl) {
                firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => firstInvalidEl.focus(), 300);
            }
            return false;
        }

        // Tampilkan status loading tanpa memutus payload multipart browser
        btnSubmit.classList.add('pointer-events-none', 'opacity-80', 'cursor-not-allowed');
        btnText.textContent = 'Menyimpan data si kecil...';
        btnIcon.classList.add('hidden');
        btnSpinner.classList.remove('hidden');
        alertBox.classList.add('hidden');

        // Hindari penonaktifan tombol secara sinkron yang dapat menggugurkan payload form di sebagian browser
        setTimeout(function () {
            btnSubmit.disabled = true;
        }, 100);
    });

    // Pulihkan status tombol jika browser memuat halaman dari cache (Back/Forward)
    window.addEventListener('pageshow', function () {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('pointer-events-none', 'opacity-80', 'cursor-not-allowed');
            btnText.textContent = 'Simpan & Buka Buku KIA Si Kecil';
            btnIcon.classList.remove('hidden');
            btnSpinner.classList.add('hidden');
        }
    });
});

function previewBalitaFoto(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 3 * 1024 * 1024; // 3MB

        if (file.size > maxSize) {
            alert('Ukuran foto yang dipilih (' + (file.size / (1024 * 1024)).toFixed(2) + 'MB) melebihi batas maksimal 3MB. Silakan pilih foto dengan ukuran lebih kecil.');
            input.value = '';
            const preview = document.getElementById('previewFotoBalita');
            const placeholder = document.getElementById('placeholderFotoBalita');
            if (preview) { preview.src = '#'; preview.classList.add('hidden'); }
            if (placeholder) { placeholder.classList.remove('hidden'); }
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewFotoBalita');
            const placeholder = document.getElementById('placeholderFotoBalita');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
