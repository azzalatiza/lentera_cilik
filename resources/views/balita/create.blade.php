{{-- Form Tambah Data Balita (Kader/Admin) | Ditampilkan oleh BalitaController::create() | Simpan ke tabel 'balita' lewat BalitaController::store() --}}
@extends('layouts.app')

@section('title', 'Pendaftaran Balita Baru')
@section('header_title', 'Pendaftaran Identitas Balita Baru')
@section('header_subtitle', 'Masukkan identitas anak dan catatan riwayat lahir ke dalam basis data posyandu.')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <a href="{{ route('balita.index') }}" class="hover:text-[#0F2418] font-medium transition">Data Balita</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418]">Tambah Balita Baru</span>
    </nav>

    <div class="bg-white rounded-3xl p-8 border border-[#E2EBE5] shadow-xs">
        <form action="{{ route('balita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Bagian 1: Posyandu Binaan -->
            <div class="border-b border-[#E2EBE5] pb-6">
                <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-4">1. Posyandu Binaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="posyandu_id" class="block text-xs font-medium text-[#334155] mb-1">Posyandu Pelaksana *</label>
                        @if(auth()->user()->isKader() && auth()->user()->posyandu)
                            <input type="hidden" name="posyandu_id" value="{{ auth()->user()->posyandu_id }}">
                            <div class="px-4 py-2.5 rounded-xl bg-[#EDFBD3] border border-[#CBD5E1] text-[#0F2418] text-xs font-bold flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0F2418]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>{{ auth()->user()->posyandu->nama_posyandu }} (Otomatis unit penugasan Anda)</span>
                            </div>
                        @else
                            <select name="posyandu_id" id="posyandu_id" required class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]">
                                <option value="">-- Pilih Posyandu --</option>
                                @foreach($posyanduList as $pos)
                                    <option value="{{ $pos->id }}" {{ old('posyandu_id') == $pos->id ? 'selected' : '' }}>
                                        {{ $pos->nama_posyandu }} ({{ $pos->kelurahan_desa }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div>
                        <label for="orang_tua_id" class="block text-xs font-medium text-[#334155] mb-1">Tautkan Orang Tua (Opsional)</label>
                        <select name="orang_tua_id" id="orang_tua_id" class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]">
                            <option value="">-- Belum Ditautkan --</option>
                            @foreach($orangTuaList as $ot)
                                <option value="{{ $ot->id }}" {{ old('orang_tua_id') == $ot->id ? 'selected' : '' }}>
                                    Ibu: {{ $ot->nama_ibu }} {{ $ot->nama_ayah ? ' / Ayah: ' . $ot->nama_ayah : '' }} ({{ $ot->no_hp }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Identitas Ananda -->
            <div class="border-b border-[#E2EBE5] pb-6">
                <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-4">2. Identitas Diri Balita</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_lengkap" class="block text-xs font-medium text-[#334155] mb-1">Nama Lengkap Anak *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="Contoh: Muhammad Farhan Al-Fatih">
                    </div>

                    <div>
                        <label for="nama_panggilan" class="block text-xs font-medium text-[#334155] mb-1">Nama Panggilan</label>
                        <input type="text" id="nama_panggilan" name="nama_panggilan" value="{{ old('nama_panggilan') }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="Contoh: Farhan">
                    </div>

                    <div>
                        <label for="nik" class="block text-xs font-medium text-[#334155] mb-1">NIK Anak (16 digit jika ada)</label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="3201xxxxxxxxxxxx">
                    </div>

                    <div>
                        <label for="no_kartu_keluarga" class="block text-xs font-medium text-[#334155] mb-1">Nomor Kartu Keluarga (KK)</label>
                        <input type="text" id="no_kartu_keluarga" name="no_kartu_keluarga" value="{{ old('no_kartu_keluarga') }}" maxlength="16"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="3201xxxxxxxxxxxx">
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block text-xs font-medium text-[#334155] mb-1">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" required class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]">
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label for="golongan_darah" class="block text-xs font-medium text-[#334155] mb-1">Golongan Darah</label>
                        <select name="golongan_darah" id="golongan_darah" class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]">
                            <option value="Tidak Tahu" {{ old('golongan_darah') == 'Tidak Tahu' ? 'selected' : '' }}>Tidak Tahu</option>
                            <option value="A" {{ old('golongan_darah') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('golongan_darah') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="AB" {{ old('golongan_darah') == 'AB' ? 'selected' : '' }}>AB</option>
                            <option value="O" {{ old('golongan_darah') == 'O' ? 'selected' : '' }}>O</option>
                        </select>
                    </div>

                    <div>
                        <label for="tempat_lahir" class="block text-xs font-medium text-[#334155] mb-1">Kota / Tempat Lahir *</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="Contoh: Bandung">
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-xs font-medium text-[#334155] mb-1">Tanggal Lahir *</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" max="{{ date('Y-m-d') }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]">
                    </div>

                    <div>
                        <label for="anak_ke" class="block text-xs font-medium text-[#334155] mb-1">Anak Ke-</label>
                        <input type="number" id="anak_ke" name="anak_ke" value="{{ old('anak_ke', 1) }}" min="1" max="20"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]">
                    </div>

                    <!-- Upload Foto Profil Balita -->
                    <div class="md:col-span-2 bg-[#F8FAF8] p-4 rounded-2xl border border-[#CBD5E1]/60 flex flex-col sm:flex-row items-center gap-4">
                        <div class="relative w-20 h-20 rounded-2xl bg-[#EDFBD3] border-2 border-dashed border-[#BAF817] flex items-center justify-center overflow-hidden flex-shrink-0">
                            <img id="previewFoto" src="#" alt="Preview Foto" class="w-full h-full object-cover hidden">
                            <div id="placeholderFoto" class="text-center p-2">
                                <svg class="w-6 h-6 mx-auto text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[9px] text-[#475569] block mt-0.5">Foto Profil</span>
                            </div>
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <label for="foto_profil" class="block text-xs font-bold text-[#0F2418] mb-1">Unggah Foto Profil Balita (Opsional)</label>
                            <p class="text-[11px] text-[#475569] mb-2">Format: JPG, JPEG, PNG, WEBP (Maksimal 3MB). Foto wajah anak akan muncul di kartu KMS & dashboard.</p>
                            <input type="file" id="foto_profil" name="foto_profil" accept="image/*" onchange="previewImage(this)"
                                class="text-xs text-[#475569] file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#163323] file:text-white hover:file:bg-[#102419] cursor-pointer">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Riwayat Kelahiran -->
            <div>
                <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-4">3. Antropometri Saat Lahir (KMS Awal)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="berat_badan_lahir" class="block text-xs font-medium text-[#334155] mb-1">Berat Lahir (kg) *</label>
                        <input type="number" step="any" id="berat_badan_lahir" name="berat_badan_lahir" value="{{ old('berat_badan_lahir', '3.10') }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="Contoh: 3.25">
                        @error('berat_badan_lahir')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="panjang_badan_lahir" class="block text-xs font-medium text-[#334155] mb-1">Panjang Lahir (cm) *</label>
                        <input type="number" step="any" id="panjang_badan_lahir" name="panjang_badan_lahir" value="{{ old('panjang_badan_lahir', '49.0') }}" required
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="Contoh: 49.5">
                        @error('panjang_badan_lahir')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lingkar_kepala_lahir" class="block text-xs font-medium text-[#334155] mb-1">Lingkar Kepala Lahir (cm)</label>
                        <input type="number" step="any" id="lingkar_kepala_lahir" name="lingkar_kepala_lahir" value="{{ old('lingkar_kepala_lahir') }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                            placeholder="Contoh: 33.5">
                        @error('lingkar_kepala_lahir')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label for="catatan_khusus" class="block text-xs font-medium text-[#334155] mb-1">Catatan Khusus Kesehatan (Alergi / Riwayat Medis)</label>
                    <textarea id="catatan_khusus" name="catatan_khusus" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]"
                        placeholder="Catatan tambahan bila ada">{{ old('catatan_khusus') }}</textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E2EBE5]">
                <a href="{{ route('balita.index') }}" class="px-5 py-2.5 rounded-xl border border-[#CBD5E1] text-[#334155] text-xs font-semibold hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-md flex items-center gap-2">
                    <span>Daftarkan Balita</span>
                    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewFoto');
            const placeholder = document.getElementById('placeholderFoto');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
