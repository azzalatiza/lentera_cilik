{{-- Halaman Daftar Akun Orang Tua (Langkah 1) | Proses simpan ke tabel 'users' & 'orang_tua' di AuthController::register() --}}
@extends('layouts.auth')

@section('title', 'Pendaftaran Akun Orang Tua')
@section('card_width', 'max-w-xl')

@section('content')
<!-- Stepper Alur Pendaftaran -->
<div class="mb-6 flex items-center justify-between border-b-2 border-[#163323]/15 pb-4">
    <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-full bg-[#BAF817] text-[#163323] flex items-center justify-center text-xs font-black shadow-xs border border-[#163323]">1</div>
        <div>
            <span class="block text-xs font-bold text-[#0F2418]">Langkah 1</span>
            <span class="block text-[11px] text-[#475569] font-medium">Akun Orang Tua</span>
        </div>
    </div>
    <div class="h-0.5 flex-1 bg-[#163323]/20 mx-4"></div>
    <div class="flex items-center gap-2 opacity-60">
        <div class="w-8 h-8 rounded-full bg-[#F1F5F2] text-[#64748B] flex items-center justify-center text-xs font-bold border border-[#163323]/20">2</div>
        <div>
            <span class="block text-xs font-semibold text-[#64748B]">Langkah 2</span>
            <span class="block text-[11px] text-[#94A3B8]">Data Buah Hati</span>
        </div>
    </div>
</div>

<div class="mb-5">
    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EDFBD3] text-[#163323] text-xs font-bold border-2 border-[#163323]/25 mb-2">
        <span class="w-1.5 h-1.5 rounded-full bg-[#163323]"></span>
        <span>Khusus Orang Tua / Wali Balita</span>
    </div>
    <h2 class="text-xl sm:text-2xl font-black text-[#0F2418] tracking-tight">Registrasi Akun Bunda & Ayah</h2>
    <p class="text-xs sm:text-sm text-[#475569] font-medium mt-1">Langkah pertama: Buat akun login dan lengkapi data kontak orang tua.</p>
</div>

<form action="{{ route('register') }}" method="POST" class="space-y-4">
    @csrf

    <div class="border-b-2 border-[#163323]/15 pb-4">
        <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2.5">1. Data Akun Pengguna</h3>
        <div class="space-y-3">
            <div>
                <label for="name" class="block text-xs font-bold text-[#0F2418] mb-1">Nama Pemilik Akun *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="Contoh: Bunda Siti Aminah">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-[#0F2418] mb-1">Alamat Email Aktif *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="siti.aminah@gmail.com">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="password" class="block text-xs font-bold text-[#0F2418] mb-1">Kata Sandi *</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Min. 8 karakter">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-[#0F2418] mb-1">Ulangi Sandi *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Ketik ulang sandi">
                </div>
            </div>

            <div>
                <label for="no_hp" class="block text-xs font-bold text-[#0F2418] mb-1">Nomor WhatsApp / HP *</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required
                    class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="081234567890">
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-2.5">2. Data Orang Tua & Domisili</h3>
        <div class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="nama_ibu" class="block text-xs font-bold text-[#0F2418] mb-1">Nama Ibu Kandung *</label>
                    <input type="text" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu') }}" required
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Nama lengkap ibu">
                </div>
                <div>
                    <label for="nik_ibu" class="block text-xs font-bold text-[#0F2418] mb-1">NIK Ibu (16 digit)</label>
                    <input type="text" id="nik_ibu" name="nik_ibu" value="{{ old('nik_ibu') }}" maxlength="16"
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Opsional">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="nama_ayah" class="block text-xs font-bold text-[#0F2418] mb-1">Nama Ayah</label>
                    <input type="text" id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah') }}"
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Nama ayah">
                </div>
                <div>
                    <label for="no_kartu_keluarga" class="block text-xs font-bold text-[#0F2418] mb-1">No. KK (16 digit)</label>
                    <input type="text" id="no_kartu_keluarga" name="no_kartu_keluarga" value="{{ old('no_kartu_keluarga') }}" maxlength="16"
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="Opsional">
                </div>
            </div>

            <div>
                <label for="alamat_domisili" class="block text-xs font-bold text-[#0F2418] mb-1">Alamat Domisili Lengkap *</label>
                <textarea id="alamat_domisili" name="alamat_domisili" rows="2" required
                    class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                    placeholder="Jalan, Gang, Nomor Rumah">{{ old('alamat_domisili') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="rt" class="block text-xs font-bold text-[#0F2418] mb-1">RT</label>
                    <input type="text" id="rt" name="rt" value="{{ old('rt') }}" maxlength="5"
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="001">
                </div>
                <div>
                    <label for="rw" class="block text-xs font-bold text-[#0F2418] mb-1">RW</label>
                    <input type="text" id="rw" name="rw" value="{{ old('rw') }}" maxlength="5"
                        class="w-full px-3 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-xs transition"
                        placeholder="005">
                </div>
            </div>
        </div>
    </div>

    <button type="submit"
        class="w-full py-3.5 px-4 rounded-2xl bg-[#BAF817] text-[#163323] font-black text-sm hover:bg-[#a6e210] transition duration-200 shadow-md flex items-center justify-center gap-2 mt-4 cursor-pointer border border-[#163323]">
        <span>Lanjut Langkah 2: Daftarkan Buah Hati</span>
        <svg class="w-4 h-4 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
    </button>
</form>

<div class="mt-6 pt-4 border-t-2 border-[#163323]/15 text-center text-xs text-[#64748B]">
    Sudah memiliki akun? 
    <a href="{{ route('login') }}" class="font-bold text-[#163323] hover:underline decoration-[#BAF817] decoration-2">Masuk di Sini</a>
</div>
@endsection
