<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\JenisImunisasi;
use App\Models\RiwayatImunisasi;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ImunisasiController extends Controller
{
    /**
     * Tampilkan daftar master jenis imunisasi & log pemberian vaksin.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        // Query daftar master jenis vaksin dari tabel jenis_imunisasi
        $jenisImunisasi = JenisImunisasi::orderBy('usia_wajib_bulan', 'asc')->get();

        // Query riwayat pemberian imunisasi terbaru (tabel riwayat_imunisasi JOIN balita, jenis_imunisasi, users)
        $riwayatQuery = RiwayatImunisasi::with(['balita.posyandu', 'jenisImunisasi', 'petugas'])
            ->orderBy('tanggal_imunisasi', 'desc');

        if ($user->isOrangTua()) {
            // Orang tua HANYA boleh melihat riwayat balitanya sendiri
            $myBalitaIds = $user->orangTua ? $user->orangTua->balita()->pluck('balita.id')->toArray() : [];
            $riwayatQuery->whereIn('balita_id', $myBalitaIds);
        } elseif ($user->isKader() && $user->posyandu_id) {
            $riwayatQuery->whereHas('balita', function ($q) use ($user) {
                $q->where('posyandu_id', $user->posyandu_id);
            });
        }

        if ($request->filled('balita_id')) {
            $targetBalitaId = $request->input('balita_id');
            if ($user->isOrangTua()) {
                $myBalitaIds = $user->orangTua ? $user->orangTua->balita()->pluck('balita.id')->toArray() : [];
                if (!in_array($targetBalitaId, $myBalitaIds)) {
                    abort(403, 'Akses dibatasi. Anda hanya dapat melihat data imunisasi buah hati Anda sendiri.');
                }
            }
            $riwayatQuery->where('balita_id', $targetBalitaId);
        }

        $riwayatList = $riwayatQuery->paginate(12)->withQueryString();

        // Siapkan list balita sesuai hak akses
        if ($user->isOrangTua()) {
            $balitaList = $user->orangTua 
                ? $user->orangTua->balita()
                    ->with([
                        'posyandu.jadwalPosyandu' => function ($q) {
                            $q->where('tanggal_pelaksanaan', '>=', Carbon::today())->orderBy('tanggal_pelaksanaan', 'asc');
                        },
                        'riwayatImunisasi.jenisImunisasi', 
                        'riwayatImunisasi.petugas'
                    ])
                    ->get() 
                : collect();

            // Klasifikasikan status vaksin pintar untuk setiap balita
            foreach ($balitaList as $anak) {
                $vaksinDiterimaIds = $anak->riwayatImunisasi->where('status', 'diberikan')->pluck('jenis_imunisasi_id')->toArray();
                $anak->vaksin_jatuh_tempo = $jenisImunisasi->where('is_mandatory', true)->filter(fn($v) => $v->usia_wajib_bulan == $anak->usia_bulan && !in_array($v->id, $vaksinDiterimaIds));
                $anak->vaksin_terlewat = $jenisImunisasi->where('is_mandatory', true)->filter(fn($v) => $v->usia_wajib_bulan < $anak->usia_bulan && !in_array($v->id, $vaksinDiterimaIds));
                $anak->vaksin_mendatang = $jenisImunisasi->where('is_mandatory', true)->filter(fn($v) => $v->usia_wajib_bulan > $anak->usia_bulan && !in_array($v->id, $vaksinDiterimaIds));
                $anak->vaksin_berikutnya = $anak->vaksin_jatuh_tempo->first() ?? $anak->vaksin_mendatang->first() ?? $anak->vaksin_terlewat->first();
                $anak->jadwal_terdekat = $anak->posyandu?->jadwalPosyandu->first();
            }
        } elseif ($user->isKader() && $user->posyandu_id) {
            $balitaList = Balita::where('status_aktif', true)
                ->where('posyandu_id', $user->posyandu_id)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        } else {
            $balitaList = Balita::where('status_aktif', true)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('imunisasi.index', compact('jenisImunisasi', 'riwayatList', 'balitaList'));
    }

    /**
     * Simpan catatan pemberian vaksin kepada balita.
     */
    public function storeRiwayat(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->isOrangTua()) {
            abort(403, 'Akses dibatasi. Hanya kader atau petugas posyandu yang berwenang mencatat pemberian vaksin.');
        }
        $validated = $request->validate([
            'balita_id' => ['required', 'exists:balita,id'],
            'jenis_imunisasi_id' => ['required', 'exists:jenis_imunisasi,id'],
            'tanggal_imunisasi' => ['required', 'date', 'before_or_equal:today'],
            'nomor_batch_vaksin' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:diberikan,ditunda,tidak_diberikan'],
            'catatan_kipi' => ['nullable', 'string', 'max:500'],
            'foto_dokumentasi' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $user = Auth::user();
        $balita = Balita::findOrFail($validated['balita_id']);

        if ($user->isKader() && $user->posyandu_id && $balita->posyandu_id !== $user->posyandu_id) {
            abort(403, 'Anda hanya dapat mencatat imunisasi untuk balita di posyandu binaan Anda.');
        }

        $fotoDokumentasi = null;
        if ($request->hasFile('foto_dokumentasi')) {
            $file = $request->file('foto_dokumentasi');
            $fotoDokumentasi = 'imunisasi_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/imunisasi'), $fotoDokumentasi);
        }

        $tglLahir = Carbon::parse($balita->tanggal_lahir);
        $tglVaksin = Carbon::parse($validated['tanggal_imunisasi']);
        $usiaBulan = (int) $tglLahir->diffInMonths($tglVaksin);

        // Query INSERT catatan pemberian vaksin ke tabel riwayat_imunisasi
        $riwayat = RiwayatImunisasi::create([
            'balita_id' => $balita->id,
            'jenis_imunisasi_id' => $validated['jenis_imunisasi_id'],
            'petugas_id' => Auth::id(),
            'tanggal_imunisasi' => $validated['tanggal_imunisasi'],
            'usia_saat_vaksin_bulan' => $usiaBulan,
            'nomor_batch_vaksin' => $validated['nomor_batch_vaksin'] ?? null,
            'status' => $validated['status'],
            'catatan_kipi' => $validated['catatan_kipi'] ?? null,
            'foto_dokumentasi' => $fotoDokumentasi,
        ]);

        $vaksin = JenisImunisasi::find($validated['jenis_imunisasi_id']);
        ActivityLogger::log('create', 'imunisasi', "Mencatat pemberian vaksin {$vaksin->nama_vaksin} kepada balita {$balita->nama_lengkap}.");

        return back()->with('success', "Riwayat imunisasi {$vaksin->nama_vaksin} berhasil disimpan.");
    }
}
