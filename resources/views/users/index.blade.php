{{-- Tampilan Manajemen Akun Pengguna (Admin) | Query tabel 'users' dari UserController::index() | Tambah/ubah akun di UserController --}}
@extends('layouts.app')

@section('title', 'Manajemen Akun Pengguna')
@section('header_title', 'Kelola Akun Kader & Orang Tua')
@section('header_subtitle', 'Pusat pengelolaan identitas petugas kesehatan posyandu, penambahan kader baru, dan status akses akun.')

@section('topbar_actions')
<button type="button" onclick="document.getElementById('modalTambahKader').classList.remove('hidden')" 
    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs cursor-pointer">
    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
    <span>+ Tambah Akun Kader</span>
</button>
@endsection

@section('content')
<div class="space-y-6">
    <!-- 4 Key Executive Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total Kader -->
        <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Tenaga Kader
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ $totalKader }} <span class="text-xs font-semibold text-[#64748B]">petugas</span>
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs">
                <span class="font-bold text-[#166534]">{{ $totalKaderAktif }} kader berstatus aktif</span>
                <span class="text-[11px] text-[#64748B]">Posyandu Binaan</span>
            </div>
        </div>

        <!-- Card 2: Kader Nonaktif -->
        <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($totalKader - $totalKaderAktif) > 0 ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-slate-50 text-slate-700 border border-slate-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ ($totalKader - $totalKaderAktif) > 0 ? 'bg-rose-600' : 'bg-slate-400' }}"></span>
                        Kader Nonaktif
                    </span>
                    <div class="w-11 h-11 rounded-2xl {{ ($totalKader - $totalKaderAktif) > 0 ? 'bg-rose-100 text-rose-700' : 'bg-[#F8FAF8] text-slate-500' }} flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black {{ ($totalKader - $totalKaderAktif) > 0 ? 'text-[#DC2626]' : 'text-[#0F2418]' }} tracking-tight">
                    {{ $totalKader - $totalKaderAktif }}
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span>Akses masuk dibekukan</span>
                <span class="text-[11px] font-semibold">{{ ($totalKader - $totalKaderAktif) > 0 ? 'Perlu Ditinjau' : 'Semua Aktif' }}</span>
            </div>
        </div>

        <!-- Card 3: Total Orang Tua -->
        <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Orang Tua / Wali
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black text-[#0F2418] tracking-tight">
                    {{ $totalOrangTua }} <span class="text-xs font-semibold text-[#64748B]">wali</span>
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs">
                <span class="font-bold text-[#166534]">{{ $totalOrangTuaAktif }} akun aktif terdaftar</span>
                <span class="text-[11px] text-[#64748B]">Mandiri</span>
            </div>
        </div>

        <!-- Card 4: Orang Tua Nonaktif -->
        <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/15 hover:border-[#163323] shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($totalOrangTua - $totalOrangTuaAktif) > 0 ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-slate-50 text-slate-700 border border-slate-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ ($totalOrangTua - $totalOrangTuaAktif) > 0 ? 'bg-rose-600' : 'bg-slate-400' }}"></span>
                        Wali Nonaktif
                    </span>
                    <div class="w-11 h-11 rounded-2xl {{ ($totalOrangTua - $totalOrangTuaAktif) > 0 ? 'bg-rose-100 text-rose-700' : 'bg-[#F8FAF8] text-slate-500' }} flex items-center justify-center font-bold text-lg shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl font-black {{ ($totalOrangTua - $totalOrangTuaAktif) > 0 ? 'text-[#DC2626]' : 'text-[#0F2418]' }} tracking-tight">
                    {{ $totalOrangTua - $totalOrangTuaAktif }}
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-[#F1F5F9] flex items-center justify-between text-xs text-[#64748B]">
                <span>Akses masuk dibekukan</span>
                <span class="text-[11px] font-semibold">{{ ($totalOrangTua - $totalOrangTuaAktif) > 0 ? 'Nonaktif' : 'Lancar' }}</span>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border-2 border-[#163323]/15 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Role Tabs -->
        <div class="flex items-center gap-1.5 p-1 bg-[#F8FAF8] rounded-2xl w-full md:w-auto border border-[#E2E8F0]">
            <a href="{{ route('users.index', ['role' => 'kader', 'q' => request('q')]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $roleFilter === 'kader' ? 'bg-[#163323] text-white shadow-xs' : 'text-[#64748B] hover:text-[#0F2418]' }}">
                Kader Posyandu ({{ $totalKader }})
            </a>
            <a href="{{ route('users.index', ['role' => 'orang_tua', 'q' => request('q')]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $roleFilter === 'orang_tua' ? 'bg-[#163323] text-white shadow-xs' : 'text-[#64748B] hover:text-[#0F2418]' }}">
                Orang Tua / Wali ({{ $totalOrangTua }})
            </a>
            <a href="{{ route('users.index', ['role' => 'all', 'q' => request('q')]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $roleFilter === 'all' ? 'bg-[#163323] text-white shadow-xs' : 'text-[#64748B] hover:text-[#0F2418]' }}">
                Semua
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('users.index') }}" class="flex items-center gap-2 w-full md:w-80">
            <input type="hidden" name="role" value="{{ $roleFilter }}">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, no HP..." 
                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                Cari
            </button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border-2 border-[#163323]/15 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-[#475569] uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Peran (Role)</th>
                        <th class="py-3 px-4">Kontak (HP/WA)</th>
                        <th class="py-3 px-4">Informasi Tambahan</th>
                        <th class="py-3 px-4">Status Akun</th>
                        <th class="py-3 px-4 text-right">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse($users as $u)
                    <tr class="hover:bg-[#F8FAF8] transition group">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-[#EDFBD3] text-[#163323] font-black flex items-center justify-center text-sm flex-shrink-0 border border-[#163323]/15">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-[#0F2418] block truncate text-xs">{{ $u->name }}</span>
                                    <span class="text-[11px] text-[#64748B] block truncate">{{ $u->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                {{ $u->role === 'kader' ? 'bg-[#EDFBD3] text-[#163323] border border-[#163323]/15' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $u->role === 'kader' ? 'bg-[#163323]' : 'bg-slate-500' }}"></span>
                                <span>{{ $u->role === 'kader' ? 'Kader Posyandu' : 'Orang Tua' }}</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-[#334155] whitespace-nowrap">
                            <span class="font-medium">{{ $u->no_hp ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-[#334155]">
                            @if($u->isOrangTua() && $u->orangTua)
                                <div class="space-y-0.5">
                                    <span class="block text-xs font-bold text-[#0F2418]">Ibu: {{ $u->orangTua->nama_ibu }}</span>
                                    @if($u->orangTua->nik_ibu)
                                        <span class="block text-[10px] text-[#64748B]">NIK: {{ $u->orangTua->nik_ibu }}</span>
                                    @endif
                                    @if($u->orangTua->no_kartu_keluarga)
                                        <span class="block text-[10px] text-[#64748B]">KK: {{ $u->orangTua->no_kartu_keluarga }}</span>
                                    @endif
                                    <span class="block text-[11px] text-[#64748B] truncate max-w-[240px]" title="{{ $u->orangTua->alamat_domisili }}">
                                        {{ $u->orangTua->alamat_domisili }} @if($u->orangTua->rt || $u->orangTua->rw)(RT {{ $u->orangTua->rt ?? '-' }}/RW {{ $u->orangTua->rw ?? '-' }})@endif
                                    </span>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-[#EDFBD3] text-[10px] font-bold text-[#163323] border border-[#163323]/15">
                                        {{ $u->orangTua->balita->count() }} Buah Hati terdaftar
                                    </span>
                                </div>
                            @elseif($u->isKader())
                                <div class="space-y-1">
                                    @if($u->posyandu)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-[#EDFBD3] text-[#163323] text-[11px] font-bold border border-[#163323]/15">
                                            <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            {{ $u->posyandu->nama_posyandu }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-amber-50 text-amber-800 text-[11px] font-semibold border border-amber-200">
                                            Belum ada Posyandu
                                        </span>
                                    @endif
                                    <span class="block text-[11px] font-semibold text-[#0F2418]">{{ $u->kader?->jabatan ?? 'Kader Posyandu' }}</span>
                                    @if($u->kader?->no_sk_tugas)
                                        <span class="block text-[10px] text-[#64748B]">SK: {{ $u->kader->no_sk_tugas }}</span>
                                    @endif
                                    @if($u->kader?->nik)
                                        <span class="block text-[10px] text-[#64748B]">NIK: {{ $u->kader->nik }}</span>
                                    @endif
                                    <span class="block text-[10px] text-[#64748B]">Mulai Tugas: {{ $u->kader?->tanggal_mulai_tugas ? \Carbon\Carbon::parse($u->kader->tanggal_mulai_tugas)->format('d M Y') : $u->created_at->format('d M Y') }}</span>
                                </div>
                            @else
                                <span class="text-[#64748B]">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($u->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#DCFCE7] text-[#15803D]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                                    <span>Aktif</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#FEF2F2] text-[#DC2626]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>
                                    <span>Dinonaktifkan</span>
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @if($u->isKader())
                                <!-- Assign Posyandu Button -->
                                <button type="button" onclick="openAssignModal('{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ $u->posyandu_id ?? '' }}')"
                                    class="px-2.5 py-1 rounded-lg bg-white border border-[#CBD5E1] text-[#0F2418] text-[11px] font-bold hover:bg-[#163323] hover:text-white transition cursor-pointer shadow-2xs" title="Atur Posyandu Binaan">
                                    Tugaskan Posyandu
                                </button>
                                @endif

                                <!-- Reset Password Button -->
                                <button type="button" onclick="openResetModal('{{ $u->id }}', '{{ addslashes($u->name) }}')"
                                    class="px-2.5 py-1 rounded-lg bg-white border border-[#CBD5E1] text-[#0F2418] text-[11px] font-bold hover:bg-[#163323] hover:text-white transition cursor-pointer shadow-2xs">
                                    Reset Sandi
                                </button>

                                <!-- Toggle Active Status Form -->
                                <form action="{{ route('users.toggle_status', $u) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin {{ $u->is_active ? 'menonaktifkan' : 'mengaktifkan kembali' }} akun {{ addslashes($u->name) }}?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                        class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer shadow-2xs {{ $u->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white border border-rose-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200' }}">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-[#64748B]">
                            Belum ada akun pengguna yang sesuai dengan filter atau kata kunci pencarian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAF8]">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Akun Kader -->
<div id="modalTambahKader" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 border-2 border-[#163323]/20 shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0] mb-4">
            <div>
                <h3 class="font-extrabold text-base text-[#0F2418]">Tambah Akun Kader Baru</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Buat akun login untuk petugas kesehatan posyandu.</p>
            </div>
            <button type="button" onclick="document.getElementById('modalTambahKader').classList.add('hidden')" 
                    class="w-8 h-8 rounded-full bg-[#F8FAF8] text-[#64748B] hover:text-[#0F2418] border border-[#CBD5E1] flex items-center justify-center text-xs">
                ✕
            </button>
        </div>

        <form action="{{ route('users.store_kader') }}" method="POST" class="space-y-3.5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-[#0F2418] mb-1">Nama Lengkap Kader *</label>
                <input type="text" id="name" name="name" required placeholder="Contoh: Ibu Siti Rahayu"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-[#0F2418] mb-1">Alamat Email *</label>
                <input type="email" id="email" name="email" required placeholder="kader.siti@posyandu.id"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
            </div>

            <div>
                <label for="no_hp" class="block text-xs font-bold text-[#0F2418] mb-1">Nomor WhatsApp / HP *</label>
                <input type="text" id="no_hp" name="no_hp" required placeholder="081234567890"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="kader_nik" class="block text-xs font-bold text-[#0F2418] mb-1">NIK Kader</label>
                    <input type="text" id="kader_nik" name="nik" maxlength="16" placeholder="3204xxxxxxxxxxxx"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                </div>
                <div>
                    <label for="kader_jabatan" class="block text-xs font-bold text-[#0F2418] mb-1">Jabatan Tugas</label>
                    <input type="text" id="kader_jabatan" name="jabatan" placeholder="Kader Posyandu"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                </div>
            </div>

            <div>
                <label for="kader_posyandu_id" class="block text-xs font-bold text-[#0F2418] mb-1">Unit Posyandu Penugasan</label>
                <select id="kader_posyandu_id" name="posyandu_id"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                    <option value="">-- Pilih Posyandu (Opsional) --</option>
                    @foreach($posyanduList as $pos)
                        <option value="{{ $pos->id }}">{{ $pos->nama_posyandu }} (RW {{ $pos->rw ?? '-' }}, Kel. {{ $pos->kelurahan_desa }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-[#0F2418] mb-1">Kata Sandi Awal *</label>
                <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
            </div>

            <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalTambahKader').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-[#CBD5E1] text-[#475569] text-xs font-bold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                    Simpan Kader Baru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset Password -->
<div id="modalResetPassword" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 border-2 border-[#163323]/20 shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0] mb-4">
            <div>
                <h3 class="font-extrabold text-sm text-[#0F2418]">Reset Kata Sandi</h3>
                <p id="resetUserName" class="text-xs text-[#64748B] mt-0.5"></p>
            </div>
            <button type="button" onclick="document.getElementById('modalResetPassword').classList.add('hidden')" 
                    class="w-7 h-7 rounded-full bg-[#F8FAF8] text-[#64748B] hover:text-[#0F2418] border border-[#CBD5E1] flex items-center justify-center text-xs">
                ✕
            </button>
        </div>

        <form id="formResetPassword" method="POST" class="space-y-3.5">
            @csrf
            @method('PATCH')

            <div>
                <label for="new_password" class="block text-xs font-bold text-[#0F2418] mb-1">Kata Sandi Baru *</label>
                <input type="password" id="new_password" name="new_password" required placeholder="Minimal 8 karakter"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
            </div>

            <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalResetPassword').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-[#CBD5E1] text-[#475569] text-xs font-bold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                    Perbarui Sandi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tugaskan Posyandu -->
<div id="modalAssignPosyandu" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 border-2 border-[#163323]/20 shadow-xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0] mb-4">
            <div>
                <h3 class="font-extrabold text-sm text-[#0F2418]">Tugaskan Posyandu</h3>
                <p id="assignUserName" class="text-xs text-[#64748B] mt-0.5"></p>
            </div>
            <button type="button" onclick="document.getElementById('modalAssignPosyandu').classList.add('hidden')" 
                    class="w-7 h-7 rounded-full bg-[#F8FAF8] text-[#64748B] hover:text-[#0F2418] border border-[#CBD5E1] flex items-center justify-center text-xs">
                ✕
            </button>
        </div>

        <form id="formAssignPosyandu" method="POST" class="space-y-3.5">
            @csrf
            @method('PATCH')

            <div>
                <label for="assign_posyandu_id" class="block text-xs font-bold text-[#0F2418] mb-1">Pilih Unit Posyandu Binaan *</label>
                <select id="assign_posyandu_id" name="posyandu_id"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323]/20 focus:border-[#163323] focus:outline-none transition">
                    <option value="">-- Lepas Tugas / Belum Ada Posyandu --</option>
                    @foreach($posyanduList as $pos)
                        <option value="{{ $pos->id }}">{{ $pos->nama_posyandu }} (RW {{ $pos->rw ?? '-' }}, Kel. {{ $pos->kelurahan_desa }})</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalAssignPosyandu').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-[#CBD5E1] text-[#475569] text-xs font-bold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs">
                    Simpan Penugasan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openResetModal(userId, userName) {
    document.getElementById('resetUserName').innerText = 'Akun: ' + userName;
    document.getElementById('formResetPassword').action = '/users/' + userId + '/reset-password';
    document.getElementById('modalResetPassword').classList.remove('hidden');
}

function openAssignModal(userId, userName, currentPosyanduId) {
    document.getElementById('assignUserName').innerText = 'Kader: ' + userName;
    document.getElementById('formAssignPosyandu').action = '/users/' + userId + '/assign-posyandu';
    document.getElementById('assign_posyandu_id').value = currentPosyanduId || '';
    document.getElementById('modalAssignPosyandu').classList.remove('hidden');
}
</script>
@endsection