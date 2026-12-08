<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBalitaRequest;
use App\Models\Balita;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Services\ActivityLogger;
use App\Services\AntropometriService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BalitaController extends Controller
{
    /**
     * Daftar balita dengan pencarian dan filter posyandu.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Query utama data balita beserta relasinya (eager loading tabel posyandu, orang_tua, pemeriksaan, imunisasi)
        $query = Balita::with([
            'posyandu', 
            'orangTua', 
            'pemeriksaanTerakhir',
            'pemeriksaan' => fn($q) => $q->orderBy('tanggal_pemeriksaan', 'desc'),
            'riwayatImunisasi.jenisImunisasi'
        ]);

        // Jika orang tua, batasi hanya melihat balitanya sendiri
        if ($user->isOrangTua()) {
            $orangTuaId = $user->orangTua?->id;
            $query->whereHas('orangTua', function ($q) use ($orangTuaId) {
                $q->where('orang_tua.id', $orangTuaId);
            });
        }

        // Jika kader, batasi hanya balita yang mendaftar di posyandu binaannya
        if ($user->isKader()) {
            if ($user->posyandu_id) {
                $query->where('posyandu_id', $user->posyandu_id);
            }
        } elseif ($request->filled('posyandu_id')) {
            // Khusus admin dapat memfilter berdasarkan unit posyandu manapun
            $query->where('posyandu_id', $request->input('posyandu_id'));
        }

        // Pencarian nama atau NIK
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // Hitung total untuk quick filter tabs
        $baseQuery = clone $query;
        $awalBulan = now()->startOfMonth();

        $totalSemua = (clone $baseQuery)->count();

        $totalBelumTimbang = (clone $baseQuery)
            ->whereDoesntHave('pemeriksaan', function ($q) use ($awalBulan) {
                $q->where('tanggal_pemeriksaan', '>=', $awalBulan);
            })->count();

        $totalPerhatianKhusus = (clone $baseQuery)
            ->whereHas('pemeriksaanTerakhir', function ($q) {
                $q->whereIn('status_tb_u', ['pendek', 'sangat_pendek'])
                  ->orWhereIn('status_bb_tb', ['gizi_kurang', 'gizi_buruk'])
                  ->orWhereIn('status_bb_u', ['berat_badan_kurang', 'berat_badan_sangat_kurang']);
            })->count();

        // Terapkan filter tab aktif
        $tab = $request->input('tab', 'semua');
        if ($tab === 'belum_timbang') {
            $query->whereDoesntHave('pemeriksaan', function ($q) use ($awalBulan) {
                $q->where('tanggal_pemeriksaan', '>=', $awalBulan);
            });
        } elseif ($tab === 'perhatian_khusus') {
            $query->whereHas('pemeriksaanTerakhir', function ($q) {
                $q->whereIn('status_tb_u', ['pendek', 'sangat_pendek'])
                  ->orWhereIn('status_bb_tb', ['gizi_kurang', 'gizi_buruk'])
                  ->orWhereIn('status_bb_u', ['berat_badan_kurang', 'berat_badan_sangat_kurang']);
            });
        }

        $balitas = $query->orderBy('nama_lengkap', 'asc')->paginate(12)->withQueryString();
        $posyanduList = $user->isKader() && $user->posyandu_id 
            ? Posyandu::where('id', $user->posyandu_id)->get() 
            : Posyandu::orderBy('nama_posyandu', 'asc')->get();

        return view('balita.index', compact('balitas', 'posyanduList', 'tab', 'totalSemua', 'totalBelumTimbang', 'totalPerhatianKhusus'));
    }

    /**
     * Form tambah balita baru (Admin/Kader).
     */
    public function create(): View
    {
        $user = Auth::user();
        $posyanduList = $user->isKader() && $user->posyandu_id 
            ? Posyandu::where('id', $user->posyandu_id)->get() 
            : Posyandu::orderBy('nama_posyandu', 'asc')->get();

        $orangTuaList = OrangTua::orderBy('nama_ibu', 'asc')->get();

        return view('balita.create', compact('posyanduList', 'orangTuaList'));
    }

    /**
     * Simpan data balita baru.
     */
    public function store(StoreBalitaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        // Kunci penugasan posyandu ke posyandu binaan kader
        $posyanduId = ($user && $user->isKader() && $user->posyandu_id) 
            ? $user->posyandu_id 
            : ($validated['posyandu_id'] ?? (Posyandu::first()?->id ?? 1));

        $fotoName = null;
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $fotoName = 'balita_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/balita'), $fotoName);
        }

        $nik = !empty($validated['nik']) ? substr(preg_replace('/[^0-9]/', '', (string)$validated['nik']), 0, 16) : null;

        // Cek jika balita dengan NIK ini sudah ada di database untuk mencegah duplicate entry
        $existingBalita = $nik ? Balita::where('nik', $nik)->first() : null;

        // Query simpan baru atau perbarui data balita ke tabel balita dan relasi tabel pivot balita_orang_tua
        if ($existingBalita) {
            $existingBalita->update([
                'posyandu_id' => $posyanduId,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nama_panggilan' => $validated['nama_panggilan'] ?? $existingBalita->nama_panggilan,
                'no_kartu_keluarga' => $validated['no_kartu_keluarga'] ?? $existingBalita->no_kartu_keluarga,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'anak_ke' => $validated['anak_ke'] ?? $existingBalita->anak_ke ?? 1,
                'berat_badan_lahir' => $validated['berat_badan_lahir'],
                'panjang_badan_lahir' => $validated['panjang_badan_lahir'],
                'lingkar_kepala_lahir' => $validated['lingkar_kepala_lahir'] ?? $existingBalita->lingkar_kepala_lahir,
                'golongan_darah' => $validated['golongan_darah'] ?? $existingBalita->golongan_darah ?? 'Tidak Tahu',
                'memiliki_buku_kia' => $request->boolean('memiliki_buku_kia', true),
                'status_aktif' => $request->boolean('status_aktif', true),
                'catatan_khusus' => $validated['catatan_khusus'] ?? $existingBalita->catatan_khusus,
            ]);

            if ($fotoName) {
                $existingBalita->foto_profil = $fotoName;
                $existingBalita->save();
            }

            if (!empty($validated['orang_tua_id']) && !$existingBalita->orangTua()->where('orang_tua_id', $validated['orang_tua_id'])->exists()) {
                $existingBalita->orangTua()->attach($validated['orang_tua_id'], [
                    'hubungan' => $validated['hubungan_orang_tua'] ?? 'ibu_kandung',
                    'is_primary_contact' => true,
                ]);
            }

            $balita = $existingBalita;
        } else {
            $balita = Balita::create([
                'posyandu_id' => $posyanduId,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                'foto_profil' => $fotoName,
                'nik' => $nik,
                'no_kartu_keluarga' => $validated['no_kartu_keluarga'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'anak_ke' => $validated['anak_ke'] ?? 1,
                'berat_badan_lahir' => $validated['berat_badan_lahir'],
                'panjang_badan_lahir' => $validated['panjang_badan_lahir'],
                'lingkar_kepala_lahir' => $validated['lingkar_kepala_lahir'] ?? null,
                'golongan_darah' => $validated['golongan_darah'] ?? 'Tidak Tahu',
                'memiliki_buku_kia' => $request->boolean('memiliki_buku_kia', true),
                'status_aktif' => $request->boolean('status_aktif', true),
                'catatan_khusus' => $validated['catatan_khusus'] ?? null,
            ]);

            if (!empty($validated['orang_tua_id'])) {
                $balita->orangTua()->attach($validated['orang_tua_id'], [
                    'hubungan' => $validated['hubungan_orang_tua'] ?? 'ibu_kandung',
                    'is_primary_contact' => true,
                ]);
            }
        }

        ActivityLogger::log('create', 'balita', "Menambahkan/memperbarui data balita: {$balita->nama_lengkap} (ID: {$balita->id}) di unit posyandu {$balita->posyandu?->nama_posyandu}");

        return redirect()->route('balita.show', $balita)->with('success', "Data balita {$balita->nama_lengkap} berhasil masuk dan tersimpan ke basis data.");
    }

    /**
     * Detail balita, KMS, kurva pertumbuhan, dan imunisasi.
     */
    public function show(Balita $balita): View
    {
        $user = Auth::user();

        // Otorisasi: Jika Orang Tua, pastikan balita ini miliknya
        if ($user->isOrangTua()) {
            $isMine = $balita->orangTua()->where('user_id', $user->id)->exists();
            if (!$isMine) {
                abort(403, 'Anda hanya dapat mengakses informasi balita Anda sendiri.');
            }
        }

        // Otorisasi: Jika Kader, hanya bisa melihat balita di posyandu binaannya
        if ($user->isKader() && $user->posyandu_id) {
            if ($balita->posyandu_id !== $user->posyandu_id) {
                abort(403, 'Anda hanya dapat mengakses informasi balita yang terdaftar di posyandu binaan Anda.');
            }
        }

        $balita->load([
            'posyandu',
            'orangTua',
            'pemeriksaan.kader',
            'riwayatImunisasi.jenisImunisasi',
        ]);

        // Siapkan data grafik KMS & Kurva Standar WHO dengan kalibrasi usia bulanan berkelanjutan
        $riwayatPemeriksaan = $balita->pemeriksaan()->orderBy('usia_bulan', 'asc')->get();

        // Tracking evaluasi pertumbuhan per penimbangan (N = Naik, T = Tidak Naik)
        $evaluasiRiwayat = [];
        $prevBb = (float) $balita->berat_badan_lahir;

        foreach ($riwayatPemeriksaan as $p) {
            $eval = AntropometriService::evaluasiPertumbuhanKms((float) $p->berat_badan, $prevBb, (int) $p->usia_bulan);
            $evaluasiRiwayat[$p->id] = $eval;
            $prevBb = (float) $p->berat_badan;
        }

        $chartLabels = [];
        $chartBbData = [];
        $chartTbData = [];
        $chartWhoPlus2 = [];
        $chartWhoMedian = [];
        $chartWhoMinus2 = [];
        $chartWhoMinus3 = [];
        $chartWhoTbPlus2 = [];
        $chartWhoTbMedian = [];
        $chartWhoTbMinus2 = [];
        $chartWhoTbMinus3 = [];
        $metaBb = [];
        $metaTb = [];

        $jk = $balita->jenis_kelamin;

        // Rentang sumbu X KMS: standar 0 s/d minimal 24 bulan (atau usia anak tertinggi + 2 bulan)
        $maxPemeriksaanUsia = $riwayatPemeriksaan->max('usia_bulan') ?? 0;
        $maxUsiaKms = max(24, max((int) $balita->usia_bulan, (int) $maxPemeriksaanUsia) + 1);
        if ($maxUsiaKms > 60) {
            $maxUsiaKms = 60;
        }

        // Peta riwayat pemeriksaan per usia_bulan untuk plotting presisi
        $pemeriksaanMap = $riwayatPemeriksaan->keyBy('usia_bulan');

        for ($m = 0; $m <= $maxUsiaKms; $m++) {
            $chartLabels[] = $m === 0 ? 'Lahir' : "{$m} bln";

            $whoU = AntropometriService::getWhoBbReference($jk, $m);
            $chartWhoPlus2[] = $whoU['plus2'];
            $chartWhoMedian[] = $whoU['median'];
            $chartWhoMinus2[] = $whoU['minus2'];
            $chartWhoMinus3[] = $whoU['minus3'];

            $whoTb = AntropometriService::getWhoTbReference($jk, $m);
            $chartWhoTbPlus2[] = $whoTb['plus2'];
            $chartWhoTbMedian[] = $whoTb['median'];
            $chartWhoTbMinus2[] = $whoTb['minus2'];
            $chartWhoTbMinus3[] = $whoTb['minus3'];

            if ($m === 0) {
                $chartBbData[] = (float) $balita->berat_badan_lahir;
                $chartTbData[] = (float) $balita->panjang_badan_lahir;

                $metaBb[] = [
                    'active' => true,
                    'bb' => (float) $balita->berat_badan_lahir,
                    'label_usia' => 'Saat Lahir',
                    'tanggal' => $balita->tanggal_lahir ? $balita->tanggal_lahir->format('d/m/Y') : '-',
                    'hasil_kms' => 'Awal',
                    'hasil_label' => 'Berat Badan Lahir',
                    'zona' => '🟢 Normal',
                    'zona_desc' => 'Titik Awal Pertumbuhan',
                ];

                $metaTb[] = [
                    'active' => true,
                    'tb' => (float) $balita->panjang_badan_lahir,
                    'label_usia' => 'Saat Lahir',
                    'tanggal' => $balita->tanggal_lahir ? $balita->tanggal_lahir->format('d/m/Y') : '-',
                    'status_tb' => 'Panjang Badan Lahir',
                    'zona' => '🟢 Normal',
                ];
            } elseif ($pemeriksaanMap->has($m)) {
                $p = $pemeriksaanMap->get($m);
                $bbVal = (float) $p->berat_badan;
                $tbVal = (float) $p->tinggi_badan;
                $chartBbData[] = $bbVal;
                $chartTbData[] = $tbVal;

                $eval = $evaluasiRiwayat[$p->id] ?? null;
                $isNaik = $eval && ($eval['code'] ?? '') === 'N';
                $deltaTxt = $eval['delta_formatted'] ?? '';

                // Zona KMS BB
                if ($bbVal < $whoU['minus3']) {
                    $zonaBb = '🔴 Bawah Garis Merah (BGM)';
                    $zonaBbDesc = 'Bahaya Kurang Gizi Akut — Rujuk Segera ke Puskesmas';
                } elseif ($bbVal < $whoU['minus2']) {
                    $zonaBb = '🟡 Pita Kuning (Waspada)';
                    $zonaBbDesc = 'Batas Kurang Gizi — Tingkatkan Nutrisi/PMT';
                } else {
                    $zonaBb = '🟢 Pita Hijau (Normal & Ideal)';
                    $zonaBbDesc = 'Tumbuh Sehat & Sesuai Standar KMS';
                }

                // Zona TB Stunting
                if ($tbVal < $whoTb['minus3']) {
                    $zonaTb = '🔴 Sangat Pendek (Severely Stunted)';
                } elseif ($tbVal < $whoTb['minus2']) {
                    $zonaTb = '🟡 Pendek (Stunted)';
                } else {
                    $zonaTb = '🟢 Normal (Bebas Stunting)';
                }

                $metaBb[] = [
                    'active' => true,
                    'bb' => $bbVal,
                    'label_usia' => "Usia {$m} Bulan",
                    'tanggal' => $p->tanggal_pemeriksaan->format('d/m/Y'),
                    'hasil_kms' => $eval['code'] ?? 'N',
                    'hasil_label' => $isNaik ? "Naik (N) [{$deltaTxt}]" : "Tidak Naik (T) [{$deltaTxt}]",
                    'zona' => $zonaBb,
                    'zona_desc' => $zonaBbDesc,
                ];

                $metaTb[] = [
                    'active' => true,
                    'tb' => $tbVal,
                    'label_usia' => "Usia {$m} Bulan",
                    'tanggal' => $p->tanggal_pemeriksaan->format('d/m/Y'),
                    'status_tb' => $zonaTb,
                    'zona' => $tbVal >= $whoTb['minus2'] ? '🟢 Normal' : '⚠️ Perlu Perhatian',
                ];
            } else {
                $chartBbData[] = null;
                $chartTbData[] = null;
                $metaBb[] = ['active' => false];
                $metaTb[] = ['active' => false];
            }
        }

        $chartData = [
            'labels' => $chartLabels,
            'bb' => $chartBbData,
            'tb' => $chartTbData,
            'who_plus2' => $chartWhoPlus2,
            'who_median' => $chartWhoMedian,
            'who_minus2' => $chartWhoMinus2,
            'who_minus3' => $chartWhoMinus3,
            'who_tb_plus2' => $chartWhoTbPlus2,
            'who_tb_median' => $chartWhoTbMedian,
            'who_tb_minus2' => $chartWhoTbMinus2,
            'who_tb_minus3' => $chartWhoTbMinus3,
            'meta_bb' => $metaBb,
            'meta_tb' => $metaTb,
        ];

        // Pemeriksaan terkini untuk Hero Metrics
        $latestPemeriksaan = $riwayatPemeriksaan->last();
        $latestEvaluasi = $latestPemeriksaan ? ($evaluasiRiwayat[$latestPemeriksaan->id] ?? null) : null;

        return view('balita.show', compact('balita', 'chartData', 'evaluasiRiwayat', 'latestPemeriksaan', 'latestEvaluasi'));
    }

    /**
     * Update foto profil balita (Orang Tua / Kader / Admin).
     */
    public function updateFoto(Request $request, Balita $balita): RedirectResponse
    {
        $user = Auth::user();

        // Otorisasi
        if ($user->isOrangTua()) {
            $isMine = $balita->orangTua()->where('user_id', $user->id)->exists();
            if (!$isMine) {
                abort(403, 'Anda hanya dapat memperbarui foto anak Anda sendiri.');
            }
        } elseif ($user->isKader() && $user->posyandu_id) {
            if ($balita->posyandu_id !== $user->posyandu_id) {
                abort(403, 'Anda hanya dapat memperbarui foto balita di posyandu binaan Anda.');
            }
        }

        $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'foto_profil.required' => 'Pilih file foto balita terlebih dahulu.',
            'foto_profil.image' => 'File harus berupa foto/gambar.',
            'foto_profil.max' => 'Ukuran file foto maksimal 3MB.',
        ]);

        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($balita->foto_profil && file_exists(public_path('uploads/balita/' . $balita->foto_profil))) {
                @unlink(public_path('uploads/balita/' . $balita->foto_profil));
            }

            $file = $request->file('foto_profil');
            $filename = 'balita_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/balita'), $filename);

            $balita->update(['foto_profil' => $filename]);

            ActivityLogger::log('update', 'balita', "Memperbarui foto profil balita {$balita->nama_lengkap}.");
        }

        return back()->with('success', "Foto profil {$balita->nama_lengkap} berhasil diperbarui!");
    }

    /**
     * Hapus data balita (Khusus Admin).
     */
    public function destroy(Balita $balita): RedirectResponse
    {
        // Query hapus permanen data balita dari tabel balita
        $nama = $balita->nama_lengkap;
        $balita->delete();

        ActivityLogger::log('delete', 'balita', "Menghapus data balita: {$nama}");

        return redirect()->route('balita.index')->with('success', "Data balita {$nama} telah dihapus.");
    }
}
