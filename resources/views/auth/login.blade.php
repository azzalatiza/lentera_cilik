{{-- Halaman Login Pengguna | Ditampilkan AuthController::showLoginForm() | Proses cek email & password di AuthController::login() --}}
@extends('layouts.auth')

@section('title', 'Masuk ke Sistem')
@section('card_width', 'max-w-lg')

@section('content')
<h2 class="text-xl sm:text-2xl font-black text-[#0F2418] mb-1 tracking-tight">Selamat Datang Kembali</h2>
<p class="text-xs sm:text-sm text-[#475569] font-medium mb-5">Silakan masuk menggunakan akun petugas atau orang tua Anda.</p>

<form id="loginForm" action="{{ route('login') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="email" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-1.5">Alamat Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-sm transition"
            placeholder="nama@posyandu.id">
    </div>

    <div>
        <label for="password" class="block text-xs font-bold text-[#0F2418] uppercase tracking-wider mb-1.5">Kata Sandi</label>
        <input type="password" id="password" name="password" required
            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#0F2418] font-medium focus:outline-none focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] text-sm transition"
            placeholder="••••••••">
    </div>

    <div class="flex items-center justify-between text-xs pt-1">
        <label class="inline-flex items-center gap-2 cursor-pointer text-[#475569] font-medium">
            <input type="checkbox" name="remember" class="rounded border-[#CBD5E1] text-[#163323] focus:ring-[#163323]">
            <span>Ingat saya</span>
        </label>
    </div>

    <button type="submit"
        class="w-full py-3.5 px-4 rounded-2xl bg-[#BAF817] text-[#163323] font-black text-sm hover:bg-[#a6e210] transition duration-200 shadow-md flex items-center justify-center gap-2 mt-2 cursor-pointer border border-[#163323]">
        <span>Masuk ke Akun</span>
        <svg class="w-4 h-4 text-[#163323]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
    </button>
</form>

<!-- Quick Account Selector for Testing / Cadres -->
<div class="mt-6 pt-5 border-t-2 border-[#163323]/15">
    <div class="flex items-center justify-between gap-2.5 mb-2.5">
        <div class="flex items-center gap-1.5 min-w-0">
            <span class="text-[#D97706] text-xs flex-shrink-0">⚡</span>
            <span class="text-[10px] uppercase font-bold text-[#64748B] tracking-wider truncate">
                Masuk Cepat Akun Kader & Admin
            </span>
        </div>
        <span class="text-[10px] font-bold text-[#166534] bg-[#EDFBD3] px-2.5 py-0.5 rounded-full border border-[#163323]/15 whitespace-nowrap flex-shrink-0 shadow-2xs">
            2 Kader per Posyandu
        </span>
    </div>

    <!-- 4 Tombol Cepat Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
        <!-- Kader 1 Posyandu Melati -->
        <button type="button" onclick="fillLogin('siti.nurhaliza@lenteracilik.id', 'Kader123!')" 
                class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] hover:bg-[#EDFBD3]/50 text-left transition flex items-center gap-2.5 cursor-pointer shadow-2xs">
            <span class="w-8 h-8 rounded-lg bg-[#163323] text-[#BAF817] font-black text-xs flex items-center justify-center flex-shrink-0">S</span>
            <div class="min-w-0 flex-1 truncate">
                <div class="flex items-center justify-between">
                    <strong class="text-[#0F2418] block truncate text-[11px] font-bold">Kader Siti Nurhaliza</strong>
                    <span class="text-[9px] font-bold text-[#166534] bg-[#EDFBD3] px-1 rounded">Posyandu 2</span>
                </div>
                <span class="text-[10px] text-[#64748B] block truncate">siti.nurhaliza@lenteracilik.id</span>
            </div>
        </button>

        <!-- Kader 2 Posyandu Melati (Rekan Sejawat) -->
        <button type="button" onclick="fillLogin('rahmawati@lenteracilik.id', 'Kader123!')" 
                class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] hover:bg-[#EDFBD3]/50 text-left transition flex items-center gap-2.5 cursor-pointer shadow-2xs">
            <span class="w-8 h-8 rounded-lg bg-[#163323] text-[#BAF817] font-black text-xs flex items-center justify-center flex-shrink-0">R</span>
            <div class="min-w-0 flex-1 truncate">
                <div class="flex items-center justify-between">
                    <strong class="text-[#0F2418] block truncate text-[11px] font-bold">Kader Rahmawati</strong>
                    <span class="text-[9px] font-bold text-[#166534] bg-[#EDFBD3] px-1 rounded">Posyandu 2</span>
                </div>
                <span class="text-[10px] text-[#64748B] block truncate">rahmawati@lenteracilik.id</span>
            </div>
        </button>

        <!-- Kader Posyandu Flamboyan -->
        <button type="button" onclick="fillLogin('sri.wahyuni@lenteracilik.id', 'Kader123!')" 
                class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] hover:bg-[#EDFBD3]/50 text-left transition flex items-center gap-2.5 cursor-pointer shadow-2xs">
            <span class="w-8 h-8 rounded-lg bg-[#163323] text-[#BAF817] font-black text-xs flex items-center justify-center flex-shrink-0">W</span>
            <div class="min-w-0 flex-1 truncate">
                <div class="flex items-center justify-between">
                    <strong class="text-[#0F2418] block truncate text-[11px] font-bold">Kader Sri Wahyuni</strong>
                    <span class="text-[9px] font-bold text-[#166534] bg-[#EDFBD3] px-1 rounded">Posyandu 1</span>
                </div>
                <span class="text-[10px] text-[#64748B] block truncate">sri.wahyuni@lenteracilik.id</span>
            </div>
        </button>

        <!-- Administrator Utama -->
        <button type="button" onclick="fillLogin('admin@lenteracilik.id', 'Admin123!')" 
                class="p-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] hover:bg-[#EDFBD3]/50 text-left transition flex items-center gap-2.5 cursor-pointer shadow-2xs">
            <span class="w-8 h-8 rounded-lg bg-[#BAF817] text-[#163323] font-black text-xs flex items-center justify-center flex-shrink-0 border border-[#163323]">A</span>
            <div class="min-w-0 flex-1 truncate">
                <div class="flex items-center justify-between">
                    <strong class="text-[#0F2418] block truncate text-[11px] font-bold">Administrator</strong>
                    <span class="text-[9px] font-bold text-slate-700 bg-slate-200 px-1 rounded">Semua Unit</span>
                </div>
                <span class="text-[10px] text-[#64748B] block truncate">admin@lenteracilik.id</span>
            </div>
        </button>
    </div>

    <!-- Expandable: Lihat Semua Akun Kader (10 Kader untuk 5 Posyandu) -->
    <details class="mt-3 group">
        <summary class="text-[11px] font-bold text-[#166534] hover:text-[#0F2418] cursor-pointer flex items-center justify-between p-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1]/60">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                <span>Lihat Akun Kader Posyandu Lainnya (5 Posyandu x 2 Kader)</span>
            </span>
            <span class="text-[10px] font-bold text-[#64748B]">Buka &darr;</span>
        </summary>
        <div class="mt-2 p-3 bg-white border border-[#CBD5E1] rounded-2xl space-y-2.5 text-xs">
            <div class="text-[11px] text-[#475569] leading-relaxed pb-1 border-b border-[#F1F5F9]">
                💡 <em>Setiap kader memiliki akun email individu masing-masing dengan sandi standar: <strong>Kader123!</strong></em>
            </div>
            
            <div class="space-y-1.5">
                <span class="text-[10px] font-bold text-[#0F2418] uppercase tracking-wider block">Posyandu Flamboyan 01:</span>
                <div class="grid grid-cols-2 gap-1.5">
                    <button type="button" onclick="fillLogin('sri.wahyuni@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Sri Wahyuni</strong><br><span class="text-[9px] text-[#64748B]">sri.wahyuni@...</span>
                    </button>
                    <button type="button" onclick="fillLogin('endang.suryani@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Endang Suryani</strong><br><span class="text-[9px] text-[#64748B]">endang.suryani@...</span>
                    </button>
                </div>
            </div>

            <div class="space-y-1.5">
                <span class="text-[10px] font-bold text-[#0F2418] uppercase tracking-wider block">Posyandu Dahlia 03:</span>
                <div class="grid grid-cols-2 gap-1.5">
                    <button type="button" onclick="fillLogin('dewi.lestari@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Dewi Lestari</strong><br><span class="text-[9px] text-[#64748B]">dewi.lestari@...</span>
                    </button>
                    <button type="button" onclick="fillLogin('lisa.manoban@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Lisa Manoban</strong><br><span class="text-[9px] text-[#64748B]">lisa.manoban@...</span>
                    </button>
                </div>
            </div>

            <div class="space-y-1.5">
                <span class="text-[10px] font-bold text-[#0F2418] uppercase tracking-wider block">Posyandu Cempaka Asri 04:</span>
                <div class="grid grid-cols-2 gap-1.5">
                    <button type="button" onclick="fillLogin('anisa.putri@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Anisa Putri</strong><br><span class="text-[9px] text-[#64748B]">anisa.putri@...</span>
                    </button>
                    <button type="button" onclick="fillLogin('rina.marlina@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Rina Marlina</strong><br><span class="text-[9px] text-[#64748B]">rina.marlina@...</span>
                    </button>
                </div>
            </div>

            <div class="space-y-1.5">
                <span class="text-[10px] font-bold text-[#0F2418] uppercase tracking-wider block">Posyandu Kenanga Bunga 05:</span>
                <div class="grid grid-cols-2 gap-1.5">
                    <button type="button" onclick="fillLogin('nurul.hidayah@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Nurul Hidayah</strong><br><span class="text-[9px] text-[#64748B]">nurul.hidayah@...</span>
                    </button>
                    <button type="button" onclick="fillLogin('kartika.sari@lenteracilik.id', 'Kader123!')" class="p-1.5 text-left rounded-lg bg-[#F8FAF8] border hover:border-[#163323] truncate">
                        <strong>Kader Kartika Sari</strong><br><span class="text-[9px] text-[#64748B]">kartika.sari@...</span>
                    </button>
                </div>
            </div>
        </div>
    </details>
</div>

<div class="mt-5 pt-4 border-t-2 border-[#163323]/15 text-center text-xs text-[#64748B]">
    Bunda / Ayah belum memiliki akun? 
    <a href="{{ route('register') }}" class="font-bold text-[#163323] hover:underline decoration-[#BAF817] decoration-2">Daftar Akun Orang Tua</a>
</div>

<script>
function fillLogin(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
}
</script>
@endsection
