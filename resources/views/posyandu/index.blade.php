{{-- Tampilan Master Unit Posyandu (Admin) | Query tabel 'posyandu' & 'users' dari PosyanduController::index() | CRUD di PosyanduController --}}
@extends('layouts.app')

@section('title', 'Master Posyandu')
@section('header_title', 'Kelola Master Posyandu')
@section('header_subtitle', 'Pusat pengelolaan unit posyandu dan wilayah binaan kesehatan anak.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Posyandu -->
        <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/25 border-t-4 border-t-[#163323] shadow-xs">
            <div class="flex items-center gap-2 mb-1">
                <span class="w-8 h-8 rounded-xl bg-[#EDFBD3] text-[#0F2418] flex items-center justify-center font-bold">
                    <svg class="w-4 h-4 text-[#0F2418]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
                <h3 class="font-bold text-sm text-[#0F2418]">Tambah Unit Posyandu Baru</h3>
            </div>
            <p class="text-xs text-[#475569] mb-4">Daftarkan balai layanan atau RW posyandu baru</p>

            <form action="{{ route('posyandu.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label for="nama_posyandu" class="block text-xs font-semibold text-[#0F2418] mb-1">Nama Posyandu *</label>
                    <input type="text" id="nama_posyandu" name="nama_posyandu" value="{{ old('nama_posyandu') }}" required
                        class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]"
                        placeholder="Contoh: Posyandu Dahlia 06">
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-semibold text-[#0F2418] mb-1">Alamat Lengkap *</label>
                    <textarea id="alamat" name="alamat" rows="2" required
                        class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]"
                        placeholder="Nama jalan / Balai RW">{{ old('alamat') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="rt" class="block text-xs font-semibold text-[#334155] mb-1">RT</label>
                        <input type="text" id="rt" name="rt" value="{{ old('rt') }}" maxlength="5"
                            class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]" placeholder="001">
                    </div>
                    <div>
                        <label for="rw" class="block text-xs font-semibold text-[#334155] mb-1">RW</label>
                        <input type="text" id="rw" name="rw" value="{{ old('rw') }}" maxlength="5"
                            class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]" placeholder="004">
                    </div>
                </div>

                <div>
                    <label for="kelurahan_desa" class="block text-xs font-semibold text-[#0F2418] mb-1">Kelurahan / Desa *</label>
                    <input type="text" id="kelurahan_desa" name="kelurahan_desa" value="{{ old('kelurahan_desa') }}" required
                        class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]"
                        placeholder="Nama kelurahan">
                </div>

                <div>
                    <label for="kecamatan" class="block text-xs font-semibold text-[#0F2418] mb-1">Kecamatan *</label>
                    <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}" required
                        class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]"
                        placeholder="Nama kecamatan">
                </div>

                <div>
                    <label for="kota_kabupaten" class="block text-xs font-semibold text-[#0F2418] mb-1">Kota / Kabupaten *</label>
                    <input type="text" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten') }}" required
                        class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]"
                        placeholder="Nama kota / kabupaten">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="nama_penanggung_jawab" class="block text-xs font-semibold text-[#334155] mb-1">Penanggung Jawab</label>
                        <input type="text" id="nama_penanggung_jawab" name="nama_penanggung_jawab" value="{{ old('nama_penanggung_jawab') }}"
                            class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]" placeholder="Ibu Ketua">
                    </div>
                    <div>
                        <label for="no_telepon" class="block text-xs font-semibold text-[#334155] mb-1">Kontak Telp</label>
                        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}"
                            class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]" placeholder="08xxxx">
                    </div>
                </div>

                <!-- Bagian Penugasan Kader Saat Membuat Posyandu -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold text-[#0F2418]">Tugaskan Kader (Opsional)</label>
                        <span class="text-[10px] text-[#475569]">Bisa pilih lebih dari satu</span>
                    </div>
                    <div class="max-h-36 overflow-y-auto space-y-1 p-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20">
                        @forelse($allKaders as $kader)
                            <label class="flex items-center justify-between p-1.5 rounded-lg hover:bg-white transition cursor-pointer text-xs text-[#0F2418]">
                                <div class="flex items-center gap-2 min-w-0">
                                    <input type="checkbox" name="kader_ids[]" value="{{ $kader->id }}" class="rounded text-[#0F2418] focus:ring-[#163323]">
                                    <span class="font-medium truncate">{{ $kader->name }}</span>
                                </div>
                                @if($kader->posyandu)
                                    <span class="text-[10px] text-[#475569] bg-white px-1.5 py-0.5 rounded border border-[#CBD5E1] truncate ml-1">
                                        {{ $kader->posyandu->nama_posyandu }}
                                    </span>
                                @else
                                    <span class="text-[10px] text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-semibold ml-1">
                                        Siap ditugaskan
                                    </span>
                                @endif
                            </label>
                        @empty
                            <p class="text-xs text-[#475569] py-2 text-center">Belum ada akun kader terdaftar.</p>
                        @endforelse
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs flex items-center justify-center gap-2 mt-2">
                    <span>Simpan Unit Posyandu</span>
                    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </form>
        </div>

        <!-- Daftar Posyandu Terdaftar -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border-2 border-[#163323]/25 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b-2 border-[#163323]/15 mb-4">
                <div>
                    <h3 class="font-bold text-sm text-[#0F2418]">Daftar Posyandu Terdaftar</h3>
                    <p class="text-xs text-[#475569]">Unit posyandu aktif & penugasan kader binaan</p>
                </div>
                <span class="px-3 py-1 rounded-xl bg-[#EDFBD3] text-[#0F2418] text-xs font-bold border border-[#163323]/20">
                    {{ $posyandus->count() }} Posyandu Terdata
                </span>
            </div>

            <div class="space-y-3.5">
                @forelse($posyandus as $p)
                <div class="p-4 rounded-2xl bg-[#F8FAF8] border-2 border-[#163323]/20 hover:border-[#163323] transition shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-sm text-[#0F2418]">{{ $p->nama_posyandu }}</h4>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-white text-[#0F2418] border border-[#CBD5E1]">
                                    RT {{ $p->rt ?? '-' }} / RW {{ $p->rw ?? '-' }}
                                </span>
                            </div>
                            <p class="text-xs text-[#475569]">
                                {{ $p->alamat }}, Kel. {{ $p->kelurahan_desa }}, Kec. {{ $p->kecamatan }}, {{ $p->kota_kabupaten }}
                            </p>
                            @if($p->nama_penanggung_jawab)
                                <p class="text-[11px] text-[#334155]">
                                    <span class="font-medium text-[#475569]">Penanggung Jawab:</span> {{ $p->nama_penanggung_jawab }} 
                                    @if($p->no_telepon)
                                        <span class="text-[#475569]">({{ $p->no_telepon }})</span>
                                    @endif
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <span class="px-3 py-1 rounded-xl bg-white border border-[#CBD5E1] text-xs font-bold text-[#0F2418]">
                                {{ $p->balita_count }} Balita
                            </span>
                            <span class="px-3 py-1 rounded-xl bg-white border border-[#CBD5E1] text-xs font-bold text-[#166534]">
                                {{ $p->jadwal_posyandu_count }} Sesi
                            </span>
                            <form action="{{ route('posyandu.destroy', $p) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit {{ $p->nama_posyandu }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-[#DC2626] hover:bg-red-50 hover:text-red-700 transition" title="Hapus Posyandu">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Kader Bertugas Section -->
                    <div class="mt-3 pt-2.5 border-t border-[#E2EBE5] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                            <span class="text-[11px] font-semibold text-[#334155] flex items-center gap-1 mr-1 flex-shrink-0">
                                <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Kader Bertugas:
                            </span>
                            @forelse($p->kader as $k)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#EDFBD3] text-[#0F2418] border border-[#CBD5E1]/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#BAF817]"></span>
                                    <strong>{{ $k->name }}</strong>
                                    <span class="text-[10px] text-[#475569]">({{ $k->email }})</span>
                                </span>
                            @empty
                                <span class="text-[11px] text-[#A0AEC0] italic">Belum ada kader yang ditugaskan ke posyandu ini</span>
                            @endforelse
                        </div>

                        <!-- Tombol Kelola / Tambah Kader -->
                        <button type="button" 
                            onclick="openManageKaderModal('{{ $p->id }}', '{{ addslashes($p->nama_posyandu) }}', {{ json_encode($p->kader->pluck('id')) }})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#163323] text-white text-[11px] font-semibold hover:bg-[#102419] transition shadow-xs flex-shrink-0 cursor-pointer self-start sm:self-auto">
                            <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            <span>+ Atur / Tambah Kader</span>
                        </button>
                    </div>
                </div>
                @empty
                <p class="text-xs text-[#475569] py-8 text-center">Belum ada unit posyandu yang didaftarkan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Kelola & Tambah Kader untuk Posyandu Tertentu -->
<div id="modalManageKader" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 border-2 border-[#163323]/30 shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b-2 border-[#163323]/15 mb-4">
            <div>
                <h3 class="font-bold text-base text-[#0F2418]">Kelola Kader Bertugas</h3>
                <p id="manageKaderPosyanduTitle" class="text-xs text-[#475569] font-medium"></p>
            </div>
            <button type="button" onclick="closeManageKaderModal()" 
                    class="w-8 h-8 rounded-full bg-[#F8FAF8] text-[#475569] hover:text-[#0F2418] border border-[#163323]/20 flex items-center justify-center text-xs">
                ✕
            </button>
        </div>

        <!-- Tab Navigasi Modal -->
        <div class="flex items-center gap-1.5 p-1 bg-[#F8FAF8] rounded-2xl mb-4">
            <button type="button" id="tabBtnSelectKader" onclick="switchKaderTab('select')"
                class="flex-1 py-1.5 text-xs font-semibold rounded-xl bg-[#163323] text-white transition shadow-xs">
                Pilih Kader Terdaftar
            </button>
            <button type="button" id="tabBtnCreateKader" onclick="switchKaderTab('create')"
                class="flex-1 py-1.5 text-xs font-semibold rounded-xl text-[#475569] hover:text-[#0F2418] transition">
                + Buat Akun Kader Baru
            </button>
        </div>

        <!-- Konten Tab 1: Pilih dari Kader Terdaftar -->
        <div id="tabContentSelectKader">
            <form id="formAssignKader" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#0F2418] mb-1">Pilih Kader yang Ditugaskan di Posyandu Ini:</label>
                    <p class="text-[11px] text-[#475569] mb-2">Centang kader yang bertugas. Kader yang tidak dicentang akan dilepas penugasannya dari posyandu ini.</p>
                    
                    <div class="max-h-56 overflow-y-auto space-y-1.5 p-2 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]">
                        @forelse($allKaders as $kader)
                            <label class="flex items-center justify-between p-2 rounded-xl hover:bg-white transition cursor-pointer text-xs text-[#0F2418]">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox" name="kader_ids[]" value="{{ $kader->id }}" 
                                        class="modal-kader-checkbox rounded text-[#0F2418] focus:ring-[#163323]">
                                    <div class="min-w-0">
                                        <span class="font-bold block truncate">{{ $kader->name }}</span>
                                        <span class="text-[10px] text-[#475569] block truncate">{{ $kader->email }} | {{ $kader->no_hp ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0 ml-2">
                                    @if($kader->posyandu)
                                        <span class="text-[10px] text-[#0F2418] bg-white px-2 py-0.5 rounded-lg border border-[#CBD5E1] block text-right font-medium">
                                            {{ $kader->posyandu->nama_posyandu }}
                                        </span>
                                    @else
                                        <span class="text-[10px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-lg font-semibold block text-right">
                                            Belum Bertugas
                                        </span>
                                    @endif
                                </div>
                            </label>
                        @empty
                            <p class="text-xs text-[#475569] py-4 text-center">Belum ada akun kader dalam sistem.</p>
                        @endforelse
                    </div>
                </div>

                <div class="pt-3 border-t border-[#E2EBE5] flex items-center justify-end gap-2">
                    <button type="button" onclick="closeManageKaderModal()"
                            class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-[#334155] text-xs font-semibold hover:bg-gray-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs">
                        Simpan Penugasan Kader
                    </button>
                </div>
            </form>
        </div>

        <!-- Konten Tab 2: Buat Akun Kader Baru Langsung -->
        <div id="tabContentCreateKader" class="hidden">
            <form id="formQuickCreateKader" method="POST" class="space-y-3">
                @csrf
                <div class="p-3 rounded-2xl bg-[#EDFBD3]/50 border border-[#BAF817]/40 text-xs text-[#0F2418] mb-2">
                    💡 Akun kader yang baru dibuat ini akan langsung otomatis berstatus aktif dan ditugaskan ke posyandu ini.
                </div>

                <div>
                    <label for="qk_name" class="block text-xs font-semibold text-[#0F2418] mb-1">Nama Lengkap Kader *</label>
                    <input type="text" id="qk_name" name="name" required placeholder="Contoh: Ibu Rina Marlina"
                        class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:outline-none">
                </div>

                <div>
                    <label for="qk_email" class="block text-xs font-semibold text-[#0F2418] mb-1">Alamat Email *</label>
                    <input type="email" id="qk_email" name="email" required placeholder="kader.rina@posyandu.id"
                        class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:outline-none">
                </div>

                <div>
                    <label for="qk_no_hp" class="block text-xs font-semibold text-[#0F2418] mb-1">Nomor WhatsApp / HP *</label>
                    <input type="text" id="qk_no_hp" name="no_hp" required placeholder="081234567890"
                        class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:outline-none">
                </div>

                <div>
                    <label for="qk_password" class="block text-xs font-semibold text-[#0F2418] mb-1">Kata Sandi Akun *</label>
                    <input type="password" id="qk_password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:outline-none">
                </div>

                <div class="pt-3 border-t border-[#E2EBE5] flex items-center justify-end gap-2">
                    <button type="button" onclick="closeManageKaderModal()"
                            class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-[#334155] text-xs font-semibold hover:bg-gray-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs">
                        Buat & Tugaskan Kader
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openManageKaderModal(posyanduId, posyanduName, currentKaderIds) {
    document.getElementById('manageKaderPosyanduTitle').innerText = 'Unit Posyandu: ' + posyanduName;
    
    // Set form actions
    document.getElementById('formAssignKader').action = '/posyandu/' + posyanduId + '/kader';
    document.getElementById('formQuickCreateKader').action = '/posyandu/' + posyanduId + '/quick-kader';
    
    // Set checkboxes based on currentKaderIds
    const currentSet = new Set(currentKaderIds.map(String));
    document.querySelectorAll('.modal-kader-checkbox').forEach(cb => {
        cb.checked = currentSet.has(cb.value);
    });

    // Reset to tab 1
    switchKaderTab('select');

    document.getElementById('modalManageKader').classList.remove('hidden');
}

function closeManageKaderModal() {
    document.getElementById('modalManageKader').classList.add('hidden');
}

function switchKaderTab(tab) {
    const btnSelect = document.getElementById('tabBtnSelectKader');
    const btnCreate = document.getElementById('tabBtnCreateKader');
    const contentSelect = document.getElementById('tabContentSelectKader');
    const contentCreate = document.getElementById('tabContentCreateKader');

    if (tab === 'select') {
        btnSelect.className = 'flex-1 py-1.5 text-xs font-semibold rounded-xl bg-[#163323] text-white transition shadow-xs';
        btnCreate.className = 'flex-1 py-1.5 text-xs font-semibold rounded-xl text-[#475569] hover:text-[#0F2418] transition';
        contentSelect.classList.remove('hidden');
        contentCreate.classList.add('hidden');
    } else {
        btnCreate.className = 'flex-1 py-1.5 text-xs font-semibold rounded-xl bg-[#163323] text-white transition shadow-xs';
        btnSelect.className = 'flex-1 py-1.5 text-xs font-semibold rounded-xl text-[#475569] hover:text-[#0F2418] transition';
        contentCreate.classList.remove('hidden');
        contentSelect.classList.add('hidden');
    }
}
</script>
@endsection
