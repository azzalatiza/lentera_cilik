{{-- Tampilan Log Aktivitas / Audit Trail (Admin) | Query tabel 'activity_logs' dari ActivityLogController::index() --}}
@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('header_title', 'Jejak Audit & Log Aktivitas')
@section('header_subtitle', 'Audit trail seluruh perubahan data, pencatatan medis, dan autentikasi pengguna.')

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="bg-white rounded-3xl p-4 border-2 border-[#163323]/25 shadow-xs">
        <form method="GET" action="{{ route('activity_logs.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari deskripsi aktivitas..."
                    class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]">
            </div>

            <div class="w-full sm:w-48">
                <select name="module" class="w-full px-4 py-2.5 rounded-xl bg-[#F8FAF8] border-2 border-[#163323]/25 text-[#1E293B] text-xs focus:ring-2 focus:ring-[#163323] focus:border-[#163323]">
                    <option value="">Semua Modul</option>
                    <option value="auth" {{ request('module') == 'auth' ? 'selected' : '' }}>Autentikasi</option>
                    <option value="balita" {{ request('module') == 'balita' ? 'selected' : '' }}>Balita</option>
                    <option value="pemeriksaan" {{ request('module') == 'pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                    <option value="jadwal" {{ request('module') == 'jadwal' ? 'selected' : '' }}>Jadwal Posyandu</option>
                    <option value="imunisasi" {{ request('module') == 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                    <option value="posyandu" {{ request('module') == 'posyandu' ? 'selected' : '' }}>Posyandu</option>
                </select>
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#163323] text-white text-xs font-semibold hover:bg-[#102419] transition shadow-xs border border-[#163323]">
                Cari Log
            </button>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-3xl border-2 border-[#163323]/25 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAF8] border-b-2 border-[#163323]/20 text-[#475569] uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Modul</th>
                        <th class="py-3 px-4">Aksi</th>
                        <th class="py-3 px-4">Deskripsi Aktivitas</th>
                        <th class="py-3 px-4">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#163323]/15">
                    @forelse($logs as $log)
                    <tr class="hover:bg-[#F8FAF8]/50 transition">
                        <td class="py-3 px-4 text-[#475569] whitespace-nowrap">
                            {{ $log->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="py-3 px-4 font-semibold text-[#0F2418]">
                            {{ $log->user?->name ?? 'Sistem' }}
                            @if($log->user)
                                <span class="text-[10px] text-[#475569] block">({{ $log->user->role }})</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#EDFBD3] text-[#0F2418] uppercase">
                                {{ $log->module }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-medium capitalize text-[#1E293B]">
                            {{ $log->action }}
                        </td>
                        <td class="py-3 px-4 text-[#1E293B] max-w-md">
                            {{ $log->description }}
                        </td>
                        <td class="py-3 px-4 text-[#475569] text-[11px]">
                            {{ $log->ip_address ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-[#475569]">
                            Belum ada riwayat log aktivitas yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="p-4 border-t-2 border-[#163323]/15 bg-[#F8FAF8]">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
