{{-- Tampilan Detail Sesi & Presensi Posyandu | Data dari JadwalController::show() | Simpan kehadiran lewat JadwalController::catatKehadiran() --}}
@extends('layouts.app')

@section('title', 'Detail Jadwal Posyandu')
@section('header_title', 'Sesi Posyandu & Presensi Kunjungan')
@section('header_subtitle', 'Catat kehadiran balita dan keluhan awal saat sesi penimbangan berlangsung.')

@section('topbar_actions')
<div class="flex items-center gap-2">
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border-2 border-[#163323]/25 text-[#0F2418] text-xs font-bold hover:bg-[#EDFBD3] hover:border-[#163323] transition shadow-xs cursor-pointer no-print">
        <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        <span>Cetak Lembar Presensi</span>
    </button>
</div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb Navigation -->
    <nav class="flex items-center gap-2 text-xs text-[#475569] mb-1 no-print">
        <a href="{{ route('dashboard') }}" class="hover:text-[#0F2418] font-medium transition">Dashboard</a>
        <span class="text-[#CBD5E1]">/</span>
        <a href="{{ route('jadwal.index') }}" class="hover:text-[#0F2418] font-medium transition">Jadwal Posyandu</a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="font-bold text-[#0F2418] truncate max-w-xs">{{ $jadwal->tema_kegiatan }}</span>
    </nav>
    <!-- Schedule Info Card -->
    <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/25 border-l-4 border-l-[#BAF817] shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-[#EDFBD3] text-[#0F2418] mb-2 inline-block">
                    {{ $jadwal->tanggal_pelaksanaan->format('l, d F Y') }}
                </span>
                <h2 class="text-xl font-bold text-[#0F2418]">{{ $jadwal->tema_kegiatan }}</h2>
                <p class="text-xs text-[#475569] mt-1">
                    {{ $jadwal->posyandu?->nama_posyandu }} • Lokasi: {{ $jadwal->lokasi ?? $jadwal->posyandu?->alamat }}
                </p>
                <p class="text-xs text-[#334155] mt-1">
                    Waktu Operasional: {{ substr($jadwal->jam_mulai,0,5) }} - {{ substr($jadwal->jam_selesai,0,5) }} WIB
                </p>
            </div>

            <div class="text-right">
                <span class="text-xs text-[#475569] block">Total Kehadiran</span>
                <span class="text-3xl font-bold text-[#0F2418]">{{ $jadwal->kunjunganPosyandu->count() }}</span>
                <span class="text-xs text-[#475569]">Balita Terdata</span>
            </div>
        </div>

        <!-- Dokumentasi Sesi Kegiatan Posyandu -->
        <div class="mt-4 pt-4 border-t-2 border-[#163323]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                @if($jadwal->foto_url)
                    <img src="{{ $jadwal->foto_url }}" alt="Dokumentasi Kegiatan" class="w-14 h-14 rounded-xl object-cover border-2 border-[#BAF817] shadow-xs cursor-pointer" onclick="showPhotoModal('{{ $jadwal->foto_url }}', 'Dokumentasi: {{ addslashes($jadwal->tema_kegiatan) }}')">
                    <div>
                        <span class="text-xs font-bold text-[#0F2418] block">Dokumentasi Kegiatan Tersedia</span>
                        <button type="button" onclick="showPhotoModal('{{ $jadwal->foto_url }}', 'Dokumentasi: {{ addslashes($jadwal->tema_kegiatan) }}')" class="text-[11px] text-[#166534] font-semibold hover:underline cursor-pointer">
                            Lihat Foto Dokumentasi →
                        </button>
                    </div>
                @else
                    <div class="w-12 h-12 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/20 text-[#475569] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-[#0F2418] block">Dokumentasi Foto Belum Diunggah</span>
                        <span class="text-[11px] text-[#475569]">Unggah foto suasana posyandu hari ini sebagai arsip kegiatan.</span>
                    </div>
                @endif
            </div>

            @if(auth()->user()->isKader() || auth()->user()->isAdmin())
            <form action="{{ route('jadwal.dokumentasi', $jadwal) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                @csrf
                <input type="file" name="foto_kegiatan" required accept="image/*" class="text-xs text-[#475569] file:mr-2 file:py-1 file:px-2.5 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-[#163323] file:text-white hover:file:bg-[#102419] cursor-pointer">
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#BAF817] text-[#163323] font-bold text-xs hover:bg-[#A6E210] transition shadow-xs cursor-pointer border border-[#163323]/30">
                    Upload
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- 2 Column: Form Catat Kehadiran + Daftar Hadir -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Catat Kehadiran (Khusus Kader) -->
        @if(auth()->user()->isKader())
        <div class="bg-white rounded-3xl p-6 border-2 border-[#163323]/25 border-t-4 border-t-[#163323] shadow-xs">
            <h3 class="font-bold text-sm text-[#0F2418] mb-1">Catat Kehadiran Balita</h3>
            <p class="text-xs text-[#475569] mb-4">Pilih balita yang datang ke meja posyandu</p>

            <form action="{{ route('jadwal.kehadiran', $jadwal) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="balita_id" class="block text-xs font-semibold text-[#0F2418] mb-1">Nama Balita *</label>
                    <select name="balita_id" id="balita_id" required class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]">
                        <option value="">-- Pilih Balita --</option>
                        @foreach($balitaTersedia as $bt)
                            <option value="{{ $bt->id }}">{{ $bt->nama_lengkap }} ({{ $bt->jenis_kelamin_label }}, {{ $bt->usia_formatted }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status_kehadiran" class="block text-xs font-semibold text-[#0F2418] mb-1">Status Kehadiran *</label>
                    <select name="status_kehadiran" id="status_kehadiran" required class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]">
                        <option value="hadir">Hadir di Posyandu</option>
                        <option value="izin">Izin</option>
                        <option value="tidak_hadir">Tidak Hadir</option>
                    </select>
                </div>

                <div>
                    <label for="keluhan_awal" class="block text-xs font-semibold text-[#0F2418] mb-1">Keluhan Awal / Catatan</label>
                    <textarea name="keluhan_awal" id="keluhan_awal" rows="2" class="w-full px-3 py-2 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]" placeholder="Contoh: Batuk pilek ringan 2 hari"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs flex items-center justify-center gap-2 border border-[#163323]">
                    <span>Simpan Presensi</span>
                    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </form>
        </div>
        @endif

        <!-- List Presensi -->
        <div class="{{ auth()->user()->isKader() ? 'lg:col-span-2' : 'lg:col-span-3' }} bg-white rounded-3xl p-6 border-2 border-[#163323]/25 shadow-xs">
            <h3 class="font-bold text-sm text-[#0F2418] mb-1">Daftar Kehadiran Balita</h3>
            <p class="text-xs text-[#475569] mb-4">Balita yang telah terdaftar pada sesi kegiatan ini</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b-2 border-[#163323]/20 text-[#475569] uppercase text-[10px] tracking-wider">
                            <th class="py-2.5 px-3">Nama Balita</th>
                            <th class="py-2.5 px-3">Waktu Datang</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3">Keluhan Awal</th>
                            <th class="py-2.5 px-3">Pencatat</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#163323]/15">
                        @forelse($jadwal->kunjunganPosyandu as $k)
                        <tr class="hover:bg-[#F8FAF8] transition">
                            <td class="py-3 px-3 font-bold text-[#0F2418]">{{ $k->balita?->nama_lengkap }}</td>
                            <td class="py-3 px-3 text-[#334155]">{{ $k->waktu_kehadiran->format('H:i') }} WIB</td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#EDFBD3] text-[#0F2418] capitalize">
                                    {{ $k->status_kehadiran }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-[#475569]">{{ $k->keluhan_awal ?? '-' }}</td>
                            <td class="py-3 px-3 text-[#475569]">{{ $k->kader?->name ?? 'Kader' }}</td>
                            <td class="py-3 px-3 text-right">
                                @if(auth()->user()->isKader())
                                <a href="{{ route('pemeriksaan.create', ['balita_id' => $k->balita_id]) }}" class="px-2.5 py-1 rounded-lg bg-[#BAF817] text-[#163323] font-semibold text-[11px] hover:bg-[#A6E210] transition">
                                    + Ukur BB/TB
                                </a>
                                @else
                                <span class="text-[#475569] text-[11px]">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-[#475569]">Belum ada balita yang dicatat kehadirannya pada jadwal ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lightbox Preview Foto Dokumentasi Jadwal -->
<div id="modalPhotoPreview" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 border-2 border-[#163323]/30 shadow-2xl relative animate-fade-in">
        <div class="flex items-center justify-between pb-3 border-b-2 border-[#163323]/20 mb-3">
            <h4 id="photoModalTitle" class="font-bold text-sm text-[#0F2418] truncate">Dokumentasi Kegiatan Posyandu</h4>
            <button type="button" onclick="document.getElementById('modalPhotoPreview').classList.add('hidden')"
                    class="w-8 h-8 rounded-full bg-[#F8FAF8] text-[#475569] hover:text-[#0F2418] border border-[#163323]/20 flex items-center justify-center font-bold text-xs">
                ✕
            </button>
        </div>
        <div class="rounded-2xl overflow-hidden bg-black/5 border-2 border-[#163323]/20 flex items-center justify-center max-h-[70vh]">
            <img id="photoModalImg" src="" alt="Dokumentasi" class="w-full h-auto max-h-[65vh] object-contain">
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
