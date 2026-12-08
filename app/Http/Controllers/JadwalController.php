<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJadwalPosyanduRequest;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganPosyandu;
use App\Models\Posyandu;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JadwalController extends Controller
{
    /**
     * Tampilkan agenda kegiatan posyandu.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Otomatis sinkronkan jadwal masa lalu yang masih berstatus 'terjadwal' menjadi 'selesai'
        JadwalPosyandu::where('status', 'terjadwal')
            ->where('tanggal_pelaksanaan', '<', $today)
            ->update(['status' => 'selesai']);

        // Scope dasar berdasarkan hak akses pengguna
        $baseQuery = JadwalPosyandu::with(['posyandu', 'kunjunganPosyandu']);

        if ($user->isKader() && $user->posyandu_id) {
            // Kader hanya melihat jadwal posyandu unit binaannya
            $baseQuery->where('posyandu_id', $user->posyandu_id);
        } elseif ($user->isOrangTua()) {
            // Orang tua hanya melihat jadwal posyandu di mana buah hatinya terdaftar
            $posyanduIds = $user->orangTua?->balita()->pluck('posyandu_id')->unique()->filter();
            if ($posyanduIds->isNotEmpty()) {
                $baseQuery->whereIn('posyandu_id', $posyanduIds);
            }
        } elseif ($request->filled('posyandu_id')) {
            // Admin dapat memfilter unit posyandu manapun
            $baseQuery->where('posyandu_id', $request->input('posyandu_id'));
        }

        // Tab filter: 'mendatang' (default), 'selesai', 'semua'
        $statusTab = $request->input('tab', 'mendatang');
        $query = clone $baseQuery;

        if ($statusTab === 'mendatang') {
            // Hanya tampilkan agenda aktif hari ini & mendatang (bukan pajangan masa lalu)
            $query->where('tanggal_pelaksanaan', '>=', $today)
                  ->where('status', '!=', 'dibatalkan')
                  ->orderBy('tanggal_pelaksanaan', 'asc');
        } elseif ($statusTab === 'selesai') {
            // Riwayat agenda posyandu yang telah selesai dilaksanakan
            $query->where(function ($q) use ($today) {
                $q->where('tanggal_pelaksanaan', '<', $today)
                  ->orWhere('status', 'selesai');
            })->orderBy('tanggal_pelaksanaan', 'desc');
        } else {
            // Semua riwayat agenda
            $query->orderBy('tanggal_pelaksanaan', 'desc');
        }

        // Hitung total untuk badge chip navigasi tab
        $totalMendatang = (clone $baseQuery)
            ->where('tanggal_pelaksanaan', '>=', $today)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $totalSelesai = (clone $baseQuery)
            ->where(function ($q) use ($today) {
                $q->where('tanggal_pelaksanaan', '<', $today)
                  ->orWhere('status', 'selesai');
            })->count();

        $totalSemua = (clone $baseQuery)->count();

        $jadwals = $query->paginate(9)->withQueryString();
        $posyanduList = ($user->isKader() && $user->posyandu_id) 
            ? Posyandu::where('id', $user->posyandu_id)->get() 
            : Posyandu::orderBy('nama_posyandu', 'asc')->get();

        return view('jadwal.index', compact(
            'jadwals',
            'posyanduList',
            'statusTab',
            'totalMendatang',
            'totalSelesai',
            'totalSemua'
        ));
    }

    /**
     * Form tambah jadwal posyandu (Admin/Kader).
     */
    public function create(): View
    {
        $user = Auth::user();
        $posyanduList = $user->isKader() && $user->posyandu_id 
            ? Posyandu::where('id', $user->posyandu_id)->get() 
            : Posyandu::orderBy('nama_posyandu', 'asc')->get();

        return view('jadwal.create', compact('posyanduList'));
    }

    /**
     * Simpan jadwal baru.
     */
    public function store(StoreJadwalPosyanduRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        if ($user->isKader() && $user->posyandu_id) {
            $validated['posyandu_id'] = $user->posyandu_id;
        }

        // Query INSERT jadwal kegiatan baru ke tabel jadwal_posyandu
        $jadwal = JadwalPosyandu::create($validated);

        ActivityLogger::log('create', 'jadwal', "Membuat jadwal posyandu: {$jadwal->tema_kegiatan} pada tanggal {$jadwal->tanggal_pelaksanaan->format('d/m/Y')}");

        return redirect()->route('jadwal.show', $jadwal)->with('success', 'Jadwal posyandu berhasil dibuat.');
    }

    /**
     * Detail jadwal & presensi kunjungan balita.
     */
    public function show(JadwalPosyandu $jadwal): View
    {
        $user = Auth::user();
        if ($user->isOrangTua()) {
            abort(403, 'Akses dibatasi. Meja presensi hanya dapat diakses oleh kader atau administrator posyandu.');
        }

        if ($user->isKader() && $user->posyandu_id && $jadwal->posyandu_id !== $user->posyandu_id) {
            abort(403, 'Anda hanya dapat mengakses agenda jadwal posyandu binaan Anda.');
        }

        $jadwal->load(['posyandu', 'kunjunganPosyandu.balita', 'kunjunganPosyandu.kader']);

        // Balita terdaftar di posyandu ini yang belum dicatat kehadirannya
        $hadirBalitaIds = $jadwal->kunjunganPosyandu->pluck('balita_id');
        $balitaTersedia = Balita::where('posyandu_id', $jadwal->posyandu_id)
            ->where('status_aktif', true)
            ->whereNotIn('id', $hadirBalitaIds)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('jadwal.show', compact('jadwal', 'balitaTersedia'));
    }

    /**
     * Catat presensi kunjungan balita pada sesi posyandu ini.
     */
    public function catatKehadiran(Request $request, JadwalPosyandu $jadwal): RedirectResponse
    {
        $user = Auth::user();
        if ($user->isOrangTua()) {
            abort(403, 'Akses dibatasi. Anda tidak memiliki wewenang untuk mencatat presensi.');
        }

        $validated = $request->validate([
            'balita_id' => ['required', 'exists:balita,id'],
            'status_kehadiran' => ['required', 'in:hadir,tidak_hadir,izin'],
            'keluhan_awal' => ['nullable', 'string', 'max:500'],
        ]);

        // Query simpan atau perbarui presensi balita ke tabel kunjungan_posyandu
        KunjunganPosyandu::updateOrCreate(
            [
                'jadwal_posyandu_id' => $jadwal->id,
                'balita_id' => $validated['balita_id'],
            ],
            [
                'kader_id' => Auth::id(),
                'waktu_kehadiran' => Carbon::now(),
                'status_kehadiran' => $validated['status_kehadiran'],
                'keluhan_awal' => $validated['keluhan_awal'] ?? null,
            ]
        );

        $balita = Balita::find($validated['balita_id']);
        ActivityLogger::log('create', 'kunjungan', "Mencatat kehadiran balita {$balita->nama_lengkap} pada jadwal {$jadwal->tema_kegiatan}.");

        return back()->with('success', "Presensi {$balita->nama_lengkap} berhasil dicatat.");
    }

    /**
     * Unggah foto dokumentasi kegiatan jadwal posyandu.
     */
    public function uploadDokumentasi(Request $request, JadwalPosyandu $jadwal): RedirectResponse
    {
        $user = Auth::user();
        if ($user->isOrangTua()) {
            abort(403, 'Akses dibatasi.');
        }
        if ($user->isKader() && $user->posyandu_id && $jadwal->posyandu_id !== $user->posyandu_id) {
            abort(403, 'Anda hanya dapat mengunggah dokumentasi untuk jadwal posyandu binaan Anda.');
        }

        $request->validate([
            'foto_kegiatan' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'foto_kegiatan.required' => 'Pilih file foto dokumentasi kegiatan terlebih dahulu.',
            'foto_kegiatan.image' => 'File harus berupa foto/gambar.',
            'foto_kegiatan.max' => 'Ukuran file foto maksimal 3MB.',
        ]);

        if ($request->hasFile('foto_kegiatan')) {
            if ($jadwal->foto_kegiatan && file_exists(public_path('uploads/jadwal/' . $jadwal->foto_kegiatan))) {
                @unlink(public_path('uploads/jadwal/' . $jadwal->foto_kegiatan));
            }

            $file = $request->file('foto_kegiatan');
            $filename = 'jadwal_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/jadwal'), $filename);

            $jadwal->update(['foto_kegiatan' => $filename]);
            ActivityLogger::log('update', 'jadwal', "Mengunggah foto dokumentasi kegiatan posyandu {$jadwal->tema_kegiatan}.");
        }

        return back()->with('success', 'Foto dokumentasi kegiatan posyandu berhasil disimpan!');
    }
}
