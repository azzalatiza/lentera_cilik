<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\JenisImunisasi;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\AntropometriService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard sesuai role pengguna.
     */
    public function index(Request $request): View
    {
        // Arahkan tampilan dashboard sesuai role akun yang sedang login (admin, kader, atau orang_tua)
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        if ($user->isKader()) {
            return $this->kaderDashboard($request);
        }

        return $this->orangTuaDashboard($user);
    }

    private function adminDashboard(): View
    {
        // Query hitung statistik utama dari tabel posyandu, users, balita, dan pemeriksaan
        $totalPosyandu = Posyandu::count();
        $totalKader = User::where('role', 'kader')->where('is_active', true)->count();
        $totalBalita = Balita::where('status_aktif', true)->count();
        
        $awalBulan = Carbon::now()->startOfMonth();
        $totalPemeriksaanBulanIni = Pemeriksaan::where('tanggal_pemeriksaan', '>=', $awalBulan)->count();

        // Query ringkasan status gizi terkini (hitung balita unik per kategori status TB/U & BB/TB)
        $stuntingSummary = [
            'sangat_pendek' => Pemeriksaan::where('status_tb_u', 'sangat_pendek')->distinct('balita_id')->count('balita_id'),
            'pendek' => Pemeriksaan::where('status_tb_u', 'pendek')->distinct('balita_id')->count('balita_id'),
            'normal' => Pemeriksaan::where('status_tb_u', 'normal')->distinct('balita_id')->count('balita_id'),
            'tinggi' => Pemeriksaan::where('status_tb_u', 'tinggi')->distinct('balita_id')->count('balita_id'),
        ];

        $wastingSummary = [
            'gizi_buruk' => Pemeriksaan::where('status_bb_tb', 'gizi_buruk')->distinct('balita_id')->count('balita_id'),
            'gizi_kurang' => Pemeriksaan::where('status_bb_tb', 'gizi_kurang')->distinct('balita_id')->count('balita_id'),
            'gizi_baik' => Pemeriksaan::where('status_bb_tb', 'gizi_baik')->distinct('balita_id')->count('balita_id'),
            'berisiko_gizi_lebih' => Pemeriksaan::where('status_bb_tb', 'berisiko_gizi_lebih')->distinct('balita_id')->count('balita_id'),
        ];

        // Query log aktivitas terbaru, jadwal posyandu mendatang, dan daftar kader untuk dashboard admin
        $recentActivities = ActivityLog::with('user')->orderBy('created_at', 'desc')->limit(8)->get();
        $jadwalMendatang = JadwalPosyandu::with('posyandu')
            ->where('tanggal_pelaksanaan', '>=', Carbon::today())
            ->orderBy('tanggal_pelaksanaan', 'asc')
            ->limit(5)
            ->get();

        $kaderList = User::where('role', 'kader')
            ->with('posyandu')
            ->orderBy('is_active', 'desc')
            ->orderBy('name', 'asc')
            ->limit(8)
            ->get();

        return view('dashboard.admin', compact(
            'totalPosyandu',
            'totalKader',
            'totalBalita',
            'totalPemeriksaanBulanIni',
            'stuntingSummary',
            'wastingSummary',
            'recentActivities',
            'jadwalMendatang',
            'kaderList'
        ));
    }

    private function kaderDashboard(?Request $request = null): View
    {
        $user = Auth::user();
        $posyanduId = $user->posyandu_id;
        $filterKader = $request ? $request->input('filter_kader', 'semua') : 'semua';

        // Query Balita terdaftar di Posyandu binaan kader (atau semua jika belum ditugaskan)
        $balitaBase = Balita::where('status_aktif', true);
        if ($posyanduId) {
            $balitaBase->where('posyandu_id', $posyanduId);
        }

        $totalBalita = (clone $balitaBase)->count();
        $balitaLaki = (clone $balitaBase)->where('jenis_kelamin', 'L')->count();
        $balitaPerempuan = (clone $balitaBase)->where('jenis_kelamin', 'P')->count();

        $awalBulan = Carbon::now()->startOfMonth();

        // Scope query pemeriksaan khusus balita di posyandu binaan
        $pemeriksaanScoped = Pemeriksaan::query();
        if ($posyanduId) {
            $pemeriksaanScoped->whereHas('balita', function ($q) use ($posyanduId) {
                $q->where('posyandu_id', $posyanduId);
            });
        }

        $ditimbangBulanIni = (clone $pemeriksaanScoped)
            ->where('tanggal_pemeriksaan', '>=', $awalBulan)
            ->distinct('balita_id')
            ->count('balita_id');

        $ditimbangOlehSayaBulanIni = (clone $pemeriksaanScoped)
            ->where('kader_id', $user->id)
            ->where('tanggal_pemeriksaan', '>=', $awalBulan)
            ->distinct('balita_id')
            ->count('balita_id');

        $totalPemeriksaanSaya = (clone $pemeriksaanScoped)
            ->where('kader_id', $user->id)
            ->count();

        $persentaseDitimbang = $totalBalita > 0 ? round(($ditimbangBulanIni / $totalBalita) * 100) : 0;
        $belumDitimbangCount = max(0, $totalBalita - $ditimbangBulanIni);

        // Ringkasan Stunting & Gizi Balita khusus posyandu binaan
        $totalStunting = (clone $pemeriksaanScoped)
            ->whereIn('status_tb_u', ['pendek', 'sangat_pendek'])
            ->distinct('balita_id')
            ->count('balita_id');

        $totalWasting = (clone $pemeriksaanScoped)
            ->whereIn('status_bb_tb', ['gizi_kurang', 'gizi_buruk'])
            ->distinct('balita_id')
            ->count('balita_id');

        $totalGiziBaik = (clone $pemeriksaanScoped)
            ->where('status_bb_tb', 'gizi_baik')
            ->distinct('balita_id')
            ->count('balita_id');

        // Balita yang belum ditimbang bulan ini di posyandu binaan
        $balitaBelumDitimbang = (clone $balitaBase)
            ->with('posyandu')
            ->whereDoesntHave('pemeriksaan', function ($q) use ($awalBulan) {
                $q->where('tanggal_pemeriksaan', '>=', $awalBulan);
            })
            ->orderBy('nama_lengkap', 'asc')
            ->limit(5)
            ->get();

        // Jadwal posyandu aktif khusus posyandu binaan kader
        $jadwalQuery = JadwalPosyandu::with('posyandu');
        if ($posyanduId) {
            $jadwalQuery->where('posyandu_id', $posyanduId);
        }

        $jadwalAktif = (clone $jadwalQuery)
            ->where('tanggal_pelaksanaan', '>=', Carbon::today())
            ->orderBy('tanggal_pelaksanaan', 'asc')
            ->limit(4)
            ->get();

        if ($jadwalAktif->isEmpty()) {
            $jadwalAktif = (clone $jadwalQuery)
                ->orderBy('tanggal_pelaksanaan', 'desc')
                ->limit(4)
                ->get();
        }

        // Pemeriksaan terbaru khusus balita binaan posyandu kader (mendukung filter pemeriksa: semua tim vs oleh saya)
        $pemeriksaanTerbaruQuery = (clone $pemeriksaanScoped)
            ->with(['balita.posyandu', 'kader']);

        if ($filterKader === 'saya') {
            $pemeriksaanTerbaruQuery->where('kader_id', $user->id);
        }

        $pemeriksaanTerbaru = $pemeriksaanTerbaruQuery
            ->orderBy('tanggal_pemeriksaan', 'desc')
            ->limit(10)
            ->get();

        // Balita yang memerlukan perhatian khusus di posyandu binaan kader (Deduplikasi: hanya pemeriksaan TERAKHIR per balita unik)
        $latestExamIds = (clone $pemeriksaanScoped)
            ->selectRaw('MAX(id) as id')
            ->groupBy('balita_id')
            ->pluck('id');

        $balitaPerhatianKhusus = Pemeriksaan::whereIn('id', $latestExamIds)
            ->with(['balita.posyandu'])
            ->where(function ($q) {
                $q->whereIn('status_tb_u', ['sangat_pendek', 'pendek'])
                  ->orWhereIn('status_bb_tb', ['gizi_buruk', 'gizi_kurang'])
                  ->orWhereIn('status_bb_u', ['berat_badan_sangat_kurang', 'berat_badan_kurang']);
            })
            ->orderBy('tanggal_pemeriksaan', 'desc')
            ->limit(8)
            ->get();

        // Deteksi Klinis Bahaya 2T (Dua Kali Berturut-turut Berat Badan Tidak Naik) standar Buku KIA Kemenkes
        $balitaWithExams = (clone $balitaBase)
            ->with(['pemeriksaan', 'orangTua'])
            ->get();

        $balita2T = collect();
        $balita1TCount = 0;

        foreach ($balitaWithExams as $b) {
            // Urutkan riwayat penimbangan balita dari yang PALING BARU ke terlama (descending)
            $exams = $b->pemeriksaan->sortByDesc('tanggal_pemeriksaan')->values();
            if ($exams->count() >= 2) {
                $eTerkini = $exams[0];
                $eSebelumnya = $exams[1];

                // Evaluasi penimbangan terkini (BB Terkini dibandingkan dengan BB Sesi Sebelumnya)
                $evalTerkini = AntropometriService::evaluasiPertumbuhanKms(
                    (float) $eTerkini->berat_badan,
                    (float) $eSebelumnya->berat_badan,
                    (int) $eTerkini->usia_bulan
                );

                if (($evalTerkini['status'] ?? '') === 'T') {
                    $balita1TCount++;

                    if ($exams->count() >= 3) {
                        $eDuaSesiLalu = $exams[2];

                        // Evaluasi penimbangan sesi sebelumnya (BB Sesi Sebelumnya dibandingkan dengan BB 2 Sesi Lalu)
                        $evalSebelumnya = AntropometriService::evaluasiPertumbuhanKms(
                            (float) $eSebelumnya->berat_badan,
                            (float) $eDuaSesiLalu->berat_badan,
                            (int) $eSebelumnya->usia_bulan
                        );

                        // Kriteria Klinis 2T Kemenkes: Sesi Terkini Tidak Naik (T) DAN Sesi Sebelumnya juga Tidak Naik (T)
                        if (($evalSebelumnya['status'] ?? '') === 'T') {
                            $b->evaluasi_terkini = $evalTerkini;
                            $b->evaluasi_sebelumnya = $evalSebelumnya;
                            $b->pemeriksaan_terakhir = $eTerkini;
                            $balita2T->push($b);
                        }
                    }
                }
            }
        }

        // Hitung countdown agenda jadwal posyandu terdekat untuk kader
        $jadwalTerdekat = $jadwalAktif->first(fn($j) => Carbon::parse($j->tanggal_pelaksanaan)->isToday() || Carbon::parse($j->tanggal_pelaksanaan)->isFuture());
        $selisihHariJadwal = null;
        if ($jadwalTerdekat) {
            $selisihHariJadwal = (int) Carbon::today()->diffInDays(Carbon::parse($jadwalTerdekat->tanggal_pelaksanaan)->startOfDay(), false);
        }

        // Rekan kader yang bertugas di posyandu ini
        $rekanKader = $posyanduId 
            ? User::where('role', 'kader')->where('posyandu_id', $posyanduId)->orderBy('name', 'asc')->get() 
            : collect([$user]);

        return view('dashboard.kader', compact(
            'totalBalita',
            'balitaLaki',
            'balitaPerempuan',
            'ditimbangBulanIni',
            'persentaseDitimbang',
            'belumDitimbangCount',
            'totalStunting',
            'totalWasting',
            'totalGiziBaik',
            'balitaBelumDitimbang',
            'jadwalAktif',
            'pemeriksaanTerbaru',
            'balitaPerhatianKhusus',
            'balita2T',
            'balita1TCount',
            'jadwalTerdekat',
            'selisihHariJadwal',
            'rekanKader',
            'ditimbangOlehSayaBulanIni',
            'totalPemeriksaanSaya',
            'filterKader'
        ));
    }

    private function orangTuaDashboard(User $user): View
    {
        // Ambil profil orang tua dan daftar balita miliknya beserta riwayat pemeriksaan & imunisasi
        $orangTua = $user->orangTua;
        
        $balitas = $orangTua 
            ? $orangTua->balita()
                ->with([
                    'posyandu', 
                    'pemeriksaanTerakhir', 
                    'pemeriksaan' => fn($q) => $q->orderBy('tanggal_pemeriksaan', 'desc'),
                    'riwayatImunisasi.jenisImunisasi'
                ])
                ->get() 
            : collect();

        $awalBulan = Carbon::now()->startOfMonth();
        $semuaJenisImunisasi = JenisImunisasi::where('is_mandatory', true)->orderBy('usia_wajib_bulan', 'asc')->get();
        $totalJenisImunisasi = $semuaJenisImunisasi->count();

        // Hitung statistik pantauan untuk orang tua
        $totalBalita = $balitas->count();
        $sudahDitimbangBulanIniCount = 0;
        $belumDitimbangBulanIniCount = 0;

        foreach ($balitas as $balita) {
            // Cek apakah balita sudah ditimbang di bulan berjalan
            $terakhir = $balita->pemeriksaanTerakhir;
            $sudahBulanIni = $terakhir && $terakhir->tanggal_pemeriksaan >= $awalBulan;
            $balita->sudah_ditimbang_bulan_ini = $sudahBulanIni;
            
            if ($sudahBulanIni) {
                $sudahDitimbangBulanIniCount++;
            } else {
                $belumDitimbangBulanIniCount++;
            }

            // Hitung capaian imunisasi wajib
            $vaksinDiterimaIds = $balita->riwayatImunisasi->where('status', 'diberikan')->pluck('jenis_imunisasi_id')->toArray();
            $balita->total_vaksin_diterima = count(array_intersect($vaksinDiterimaIds, $semuaJenisImunisasi->pluck('id')->toArray()));
            $balita->persentase_imunisasi = $totalJenisImunisasi > 0 ? round(($balita->total_vaksin_diterima / $totalJenisImunisasi) * 100) : 0;

            // Rekomendasi vaksin berikutnya yang cerdas (prioritaskan usia saat ini, lalu jadwal mendatang)
            $jatuhTempo = $semuaJenisImunisasi->filter(fn($v) => $v->usia_wajib_bulan == $balita->usia_bulan && !in_array($v->id, $vaksinDiterimaIds));
            $terlewat = $semuaJenisImunisasi->filter(fn($v) => $v->usia_wajib_bulan < $balita->usia_bulan && !in_array($v->id, $vaksinDiterimaIds));
            $mendatang = $semuaJenisImunisasi->filter(fn($v) => $v->usia_wajib_bulan > $balita->usia_bulan && !in_array($v->id, $vaksinDiterimaIds));

            $balita->vaksin_jatuh_tempo = $jatuhTempo;
            $balita->vaksin_terlewat = $terlewat;
            $balita->vaksin_berikutnya = $jatuhTempo->first() ?? $mendatang->first() ?? $terlewat->first();
        }

        $posyanduIds = $balitas->pluck('posyandu_id')->filter()->unique();

        // Ambil agenda jadwal khusus di unit posyandu ananda
        $jadwalMendatang = JadwalPosyandu::with(['posyandu', 'kunjunganPosyandu'])
            ->whereIn('posyandu_id', $posyanduIds)
            ->where('tanggal_pelaksanaan', '>=', Carbon::today())
            ->orderBy('tanggal_pelaksanaan', 'asc')
            ->limit(4)
            ->get();

        // Jika belum ada jadwal mendatang aktif, sediakan jadwal terbaru dari unit tersebut
        if ($jadwalMendatang->isEmpty() && $posyanduIds->isNotEmpty()) {
            $jadwalMendatang = JadwalPosyandu::with(['posyandu', 'kunjunganPosyandu'])
                ->whereIn('posyandu_id', $posyanduIds)
                ->orderBy('tanggal_pelaksanaan', 'desc')
                ->limit(2)
                ->get();
        }

        $posyanduUtama = $balitas->first()?->posyandu;

        // Hitung countdown agenda jadwal posyandu terdekat untuk orang tua
        $jadwalTerdekat = $jadwalMendatang->first(fn($j) => Carbon::parse($j->tanggal_pelaksanaan)->isToday() || Carbon::parse($j->tanggal_pelaksanaan)->isFuture());
        $selisihHariJadwal = null;
        if ($jadwalTerdekat) {
            $selisihHariJadwal = (int) Carbon::today()->diffInDays(Carbon::parse($jadwalTerdekat->tanggal_pelaksanaan)->startOfDay(), false);
        }

        return view('dashboard.orang_tua', compact(
            'orangTua',
            'balitas',
            'totalBalita',
            'sudahDitimbangBulanIniCount',
            'belumDitimbangBulanIniCount',
            'jadwalMendatang',
            'jadwalTerdekat',
            'selisihHariJadwal',
            'totalJenisImunisasi',
            'semuaJenisImunisasi',
            'posyanduUtama'
        ));
    }
}
