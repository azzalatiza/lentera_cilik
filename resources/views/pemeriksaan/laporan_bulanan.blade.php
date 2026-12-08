{{-- Tampilan Laporan Bulanan SKDN & Stunting (Siap Cetak PDF) | Data & query dari PemeriksaanController::laporanBulanan() --}}
@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi Bulanan Posyandu — ' . ($selectedPosyandu?->nama_posyandu ?? 'Posyandu'))
@section('header_title', 'Laporan Rekapitulasi Bulanan Posyandu')
@section('header_subtitle', 'Format Resmi Surveilans Gizi, Indikator SKDN & Deteksi Stunting Standar Kemenkes RI.')

@push('styles')
<style>
@media print {
    @page {
        size: A4 landscape;
        margin: 0.8cm;
    }
    body {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    aside, header, nav, .no-print, [role="navigation"] {
        display: none !important;
    }
    main {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .print-sheet {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .print-table {
        border-collapse: collapse !important;
        width: 100% !important;
    }
    .print-table th, .print-table td {
        border: 1px solid #334155 !important;
        font-size: 8.5px !important;
        padding: 4px 4px !important;
        line-height: 1.2 !important;
        color: #000000 !important;
    }
    .print-table th {
        background-color: #f1f5f9 !important;
        font-weight: bold !important;
    }
    .print-kop {
        border-bottom: 3px double #000000 !important;
        margin-bottom: 12px !important;
        padding-bottom: 8px !important;
    }
    .print-badge {
        border: 1px solid #64748b !important;
        background: transparent !important;
        color: #000000 !important;
        padding: 1px 4px !important;
        font-size: 8px !important;
    }
}
</style>
@endpush

@section('topbar_actions')
<div class="flex items-center gap-2 no-print">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold hover:bg-[#F8FAF8] transition shadow-xs">
        <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Dashboard</span>
    </a>
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs cursor-pointer">
        <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        <span>Cetak Laporan / Simpan PDF</span>
    </button>
</div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Interactive Filter & Action Bar (Hidden When Printed) -->
    <div class="bg-white rounded-3xl p-5 border-2 border-[#163323]/15 shadow-xs no-print">
        <form method="GET" action="{{ route('pemeriksaan.laporan_bulanan') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-[#EDFBD3] text-[#163323] flex items-center justify-center font-bold text-sm shadow-2xs">
                        📅
                    </span>
                    <span class="text-xs font-bold text-[#0F2418]">Filter Laporan:</span>
                </div>

                <!-- Posyandu Selector (Jika Admin atau berpindah unit) -->
                @if(auth()->user()->isAdmin())
                <div>
                    <select name="posyandu_id" class="px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold focus:outline-none focus:border-[#163323]">
                        @foreach($posyanduList as $pos)
                            <option value="{{ $pos->id }}" {{ ($selectedPosyandu?->id == $pos->id) ? 'selected' : '' }}>
                                {{ $pos->nama_posyandu }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @else
                <div class="px-3.5 py-2 rounded-xl bg-[#EDFBD3] border border-[#163323]/20 text-[#163323] text-xs font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#163323]"></span>
                    <span>{{ $selectedPosyandu?->nama_posyandu ?? 'Posyandu' }}</span>
                </div>
                @endif

                <!-- Bulan Selector -->
                <div>
                    <select name="bulan" class="px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold focus:outline-none focus:border-[#163323]">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                Bulan: {{ $namaBulanIndonesia[$m] }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- Tahun Selector -->
                <div>
                    <select name="tahun" class="px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#0F2418] text-xs font-semibold focus:outline-none focus:border-[#163323]">
                        @for($y = 2024; $y <= 2027; $y++)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                Tahun {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Tampilkan Laporan</span>
                </button>
            </div>

            <!-- Tombol Cetak & Ekspor Backup -->
            <div class="flex items-center gap-2 pt-2 lg:pt-0 border-t lg:border-t-0 border-[#F1F5F9]">
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#163323] text-white text-xs font-bold hover:bg-[#102419] transition shadow-xs flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-[#BAF817]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>🖨️ Cetak / Simpan PDF</span>
                </button>
                <a href="{{ route('pemeriksaan.export', ['posyandu_id' => $selectedPosyandu?->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}" 
                   class="px-3.5 py-2 rounded-xl bg-[#F8FAF8] border border-[#CBD5E1] text-[#475569] text-xs font-semibold hover:bg-gray-100 transition shadow-2xs flex items-center gap-1.5" title="Unduh data mentah CSV sebagai cadangan">
                    <svg class="w-3.5 h-3.5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Cadangan CSV</span>
                </a>
            </div>
        </form>
    </div>

    <!-- DOCUMENT SHEET: A4 LANDSCAPE OFFICIAL HEALTH REPORT -->
    <div class="print-sheet bg-white rounded-3xl p-7 sm:p-10 border-2 border-[#163323]/20 shadow-md space-y-6">
        
        <!-- 1. KOP SURAT RESMI KEDINASAN -->
        <div class="print-kop border-b-4 border-double border-[#0F2418] pb-4 mb-4 text-center relative">
            <div class="flex items-center justify-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-[#163323] text-[#BAF817] flex items-center justify-center font-black text-2xl flex-shrink-0 border-2 border-[#163323]">
                    LC
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-[#334155]">
                        Pemerintah Kota Bandung • Dinas Kesehatan Kota Bandung
                    </h4>
                    <h2 class="text-base sm:text-xl font-black text-[#0F2418] uppercase tracking-tight">
                        UPT Puskesmas Kecamatan {{ $selectedPosyandu->kecamatan ?? 'Coblong' }}
                    </h2>
                    <h3 class="text-sm sm:text-base font-extrabold text-[#166534] uppercase tracking-wide">
                        Pos Pelayanan Terpadu (Posyandu) {{ $selectedPosyandu->nama_posyandu ?? 'Melati Indah 02' }}
                    </h3>
                    <p class="text-[11px] text-[#475569] mt-0.5">
                        Alamat: {{ $selectedPosyandu->alamat ?? 'Balai RW' }}, RT {{ $selectedPosyandu->rt ?? '-' }} / RW {{ $selectedPosyandu->rw ?? '-' }}, Kel. {{ $selectedPosyandu->kelurahan_desa ?? 'Sukasari' }}, Kota Bandung • Kontak: {{ $selectedPosyandu->no_telepon ?? '08123456789' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 2. JUDUL DOKUMEN & PERIODE -->
        <div class="text-center space-y-1">
            <h3 class="text-sm sm:text-base font-black text-[#0F2418] uppercase tracking-wider underline">
                Laporan Hasil Penimbangan Bulanan Balita & Pemantauan Status Gizi (SKDN)
            </h3>
            <p class="text-xs font-bold text-[#166534]">
                Periode Pelayanan: {{ strtoupper($periodeLabel) }}
            </p>
        </div>

        <!-- 3. REKAPITULASI INDIKATOR SKDN & GIZI NASIONAL -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <!-- Box SKDN -->
            <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/80 space-y-1.5">
                <span class="text-[10px] font-black uppercase text-[#64748B] tracking-wider block border-b border-[#E2E8F0] pb-1">
                    Indikator SKDN (Buku KIA)
                </span>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Sasaran Balita (S):</span>
                    <strong class="text-[#0F2418]">{{ $totalS }} Anak</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Memiliki Buku KIA (K):</span>
                    <strong class="text-[#0F2418]">{{ $totalK }} ({{ $persenK_S }}%)</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Hadir Ditimbang (D):</span>
                    <strong class="text-[#166534]">{{ $totalD }} ({{ $persenD_S }}%)</strong>
                </div>
            </div>

            <!-- Box Hasil Timbang KMS (N/T) -->
            <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/80 space-y-1.5">
                <span class="text-[10px] font-black uppercase text-[#64748B] tracking-wider block border-b border-[#E2E8F0] pb-1">
                    Kenaikan Berat Badan (KBM)
                </span>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Berat Badan Naik (N):</span>
                    <strong class="text-[#166534]">{{ $totalN }} Anak ({{ $persenN_D }}%)</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Berat Tidak Naik (T):</span>
                    <strong class="{{ $totalT > 0 ? 'text-[#DC2626]' : 'text-[#0F2418]' }}">{{ $totalT }} Anak</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Balita Baru / Awal (B):</span>
                    <strong class="text-[#0F2418]">{{ $totalB }} Anak</strong>
                </div>
            </div>

            <!-- Box Pemantauan Stunting (TB/U) -->
            <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/80 space-y-1.5">
                <span class="text-[10px] font-black uppercase text-[#64748B] tracking-wider block border-b border-[#E2E8F0] pb-1">
                    Deteksi Stunting (TB/U)
                </span>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Bebas Stunting (Normal):</span>
                    <strong class="text-[#166534]">{{ $stuntingNormal }} Anak</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Pendek (Stunted):</span>
                    <strong class="{{ $stuntingPendek > 0 ? 'text-[#D97706]' : 'text-[#0F2418]' }}">{{ $stuntingPendek }} Anak</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Sangat Pendek:</span>
                    <strong class="{{ $stuntingSangatPendek > 0 ? 'text-[#DC2626]' : 'text-[#0F2418]' }}">{{ $stuntingSangatPendek }} Anak</strong>
                </div>
            </div>

            <!-- Box Status Gizi & Pelayanan Medis -->
            <div class="p-3.5 rounded-2xl bg-[#F8FAF8] border border-[#CBD5E1]/80 space-y-1.5">
                <span class="text-[10px] font-black uppercase text-[#64748B] tracking-wider block border-b border-[#E2E8F0] pb-1">
                    Gizi Akut & Intervensi
                </span>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Status Gizi Baik:</span>
                    <strong class="text-[#166534]">{{ $giziBaik }} Anak</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Gizi Kurang / Buruk:</span>
                    <strong class="{{ ($giziKurang + $giziBuruk) > 0 ? 'text-[#DC2626]' : 'text-[#0F2418]' }}">{{ $giziKurang + $giziBuruk }} Anak</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-[#475569]">Pemberian Vit A / PMT:</span>
                    <strong class="text-[#0F2418]">{{ $vitACount }} / {{ $pmtCount }} Anak</strong>
                </div>
            </div>
        </div>

        <!-- 4. TABEL REKAPITULASI DATA UKUR BALITA -->
        <div class="overflow-x-auto">
            <table class="print-table w-full text-left text-xs border border-[#CBD5E1]">
                <thead>
                    <tr class="bg-[#F8FAF8] text-[#0F2418] uppercase text-[10px] tracking-wider font-extrabold border-b border-[#CBD5E1]">
                        <th class="py-2.5 px-2 text-center w-8">No</th>
                        <th class="py-2.5 px-2.5 whitespace-nowrap">NIK Balita</th>
                        <th class="py-2.5 px-3 min-w-[150px]">Nama Balita</th>
                        <th class="py-2.5 px-1.5 text-center">JK</th>
                        <th class="py-2.5 px-2.5">Nama Ibu</th>
                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Tgl Lahir</th>
                        <th class="py-2.5 px-1.5 text-center whitespace-nowrap">Usia</th>
                        <th class="py-2.5 px-2 text-center whitespace-nowrap">BB (kg)</th>
                        <th class="py-2.5 px-2 text-center whitespace-nowrap">TB (cm)</th>
                        <th class="py-2.5 px-2 text-center whitespace-nowrap">KMS</th>
                        <th class="py-2.5 px-2.5 whitespace-nowrap">Status BB/U</th>
                        <th class="py-2.5 px-2.5 whitespace-nowrap">Deteksi Stunting</th>
                        <th class="py-2.5 px-2.5 whitespace-nowrap">Status Gizi</th>
                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Vit A</th>
                        <th class="py-2.5 px-2.5 whitespace-nowrap">Kader Pemeriksa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($pemeriksaanList as $idx => $p)
                    <tr class="hover:bg-[#F8FAF8] transition text-[11px]">
                        <td class="py-2 px-2 text-center font-bold text-[#64748B]">{{ $idx + 1 }}</td>
                        <td class="py-2 px-2.5 font-mono text-[10px] text-[#475569]">{{ $p->balita?->nik ?? '-' }}</td>
                        <td class="py-2 px-3 font-bold text-[#0F2418]">
                            {{ $p->balita?->nama_lengkap }}
                        </td>
                        <td class="py-2 px-1.5 text-center font-bold text-[#475569]">
                            {{ $p->balita?->jenis_kelamin }}
                        </td>
                        <td class="py-2 px-2.5 text-[#334155] truncate max-w-[120px]">
                            {{ $p->balita?->orangTua?->first()?->nama_ibu ?? '-' }}
                        </td>
                        <td class="py-2 px-2 text-center text-[#475569] whitespace-nowrap">
                            {{ $p->balita?->tanggal_lahir?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="py-2 px-1.5 text-center font-semibold text-[#0F2418] whitespace-nowrap">
                            {{ $p->usia_bulan }} bln
                        </td>
                        <td class="py-2 px-2 text-center font-black text-[#0F2418] whitespace-nowrap tabular-nums">
                            {{ number_format($p->berat_badan, 2, ',', '.') }}
                        </td>
                        <td class="py-2 px-2 text-center font-black text-[#0F2418] whitespace-nowrap tabular-nums">
                            {{ number_format($p->tinggi_badan, 1, ',', '.') }}
                        </td>
                        <td class="py-2 px-2 text-center whitespace-nowrap">
                            @if(isset($p->evaluasi_kms))
                                @if($p->evaluasi_kms['status'] === 'N')
                                    <span class="print-badge px-1.5 py-0.5 rounded font-black text-[10px] bg-[#EDFBD3] text-[#166534]">N</span>
                                @elseif($p->evaluasi_kms['status'] === 'T')
                                    <span class="print-badge px-1.5 py-0.5 rounded font-black text-[10px] bg-rose-100 text-rose-700">T</span>
                                @else
                                    <span class="print-badge px-1.5 py-0.5 rounded font-bold text-[10px] bg-slate-100 text-slate-700">B</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-2 px-2.5 whitespace-nowrap text-[#334155]">
                            {{ $p->status_bb_u_ringkas }}
                        </td>
                        <td class="py-2 px-2.5 whitespace-nowrap">
                            <span class="print-badge px-2 py-0.5 rounded-full text-[10px] font-bold
                                {{ in_array($p->status_tb_u, ['pendek', 'sangat_pendek']) ? 'bg-rose-100 text-rose-800' : 'bg-[#EDFBD3] text-[#163323]' }}">
                                {{ $p->status_tb_u_ringkas }}
                            </span>
                        </td>
                        <td class="py-2 px-2.5 whitespace-nowrap">
                            <span class="print-badge px-2 py-0.5 rounded-full text-[10px] font-bold
                                {{ $p->status_bb_tb === 'gizi_baik' ? 'bg-[#EDFBD3] text-[#163323]' : 'bg-rose-100 text-rose-800' }}">
                                {{ $p->status_bb_tb_ringkas }}
                            </span>
                        </td>
                        <td class="py-2 px-2 text-center font-bold whitespace-nowrap">
                            {{ $p->pemberian_vitamin_a !== 'tidak' ? strtoupper($p->pemberian_vitamin_a) : '-' }}
                        </td>
                        <td class="py-2 px-2.5 text-[#334155] whitespace-nowrap font-medium">
                            {{ $p->kader?->name ?? 'Kader' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="15" class="py-8 text-center text-[#64748B] italic">
                            Tidak ada catatan penimbangan untuk periode {{ $periodeLabel }} di Posyandu ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 5. LEMBAR PENGESAHAN KEDINASAN (TANDA TANGAN RESMI) -->
        <div class="mt-8 pt-4 text-xs">
            <div class="text-right text-[#475569] mb-4">
                Kota Bandung, {{ date('t', strtotime("$tahun-$bulan-01")) }} {{ $namaBulanIndonesia[$bulan] }} {{ $tahun }}
            </div>

            <div class="grid grid-cols-2 gap-8 text-center">
                <!-- Tanda Tangan Bidan / Puskesmas -->
                <div class="space-y-16">
                    <div>
                        <p class="font-bold text-[#0F2418]">Mengetahui,</p>
                        <p class="text-[11px] text-[#475569]">Bidan Pembina Wilayah / Petugas Gizi Puskesmas</p>
                    </div>
                    <div>
                        <p class="font-black text-[#0F2418] border-b border-black inline-block min-w-56 pb-0.5">
                            ( .............................................................. )
                        </p>
                        <p class="text-[10px] text-[#64748B] mt-0.5">NIP. .....................................................</p>
                    </div>
                </div>

                <!-- Tanda Tangan Ketua Kader Posyandu -->
                <div class="space-y-16">
                    <div>
                        <p class="font-bold text-[#0F2418]">Penanggung Jawab Pelapor,</p>
                        <p class="text-[11px] text-[#475569]">Ketua Kader Posyandu {{ $selectedPosyandu->nama_posyandu ?? 'Melati Indah 02' }}</p>
                    </div>
                    <div>
                        <p class="font-black text-[#0F2418] border-b border-black inline-block min-w-56 pb-0.5">
                            {{ $selectedPosyandu->nama_penanggung_jawab ?? auth()->user()->name }}
                        </p>
                        <p class="text-[10px] text-[#64748B] mt-0.5">No. SK Tugas: SK-POS/{{ $tahun }}/{{ str_pad($selectedPosyandu->id ?? 1, 3, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-3 border-t border-[#CBD5E1] text-[9px] text-[#64748B] flex justify-between">
                <span>Dokumen Resmi Sistem Informasi Posyandu & Tumbuh Kembang Balita Lentera Cilik</span>
                <span>Standar Antropometri Kemenkes RI No. 2 Tahun 2020 • Standar WHO Multicentre Growth Study</span>
            </div>
        </div>

    </div>

</div>
@endsection

