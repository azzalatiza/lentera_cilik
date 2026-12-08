<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePemeriksaanRequest;
use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;
use App\Services\ActivityLogger;
use App\Services\AntropometriService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PemeriksaanController extends Controller
{
    /**
     * Form input pemeriksaan tumbuh kembang balita.
     */
    public function create(Request $request): View
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            abort(403, 'Akses pencatatan pemeriksaan fisik hanya diperuntukkan bagi kader posyandu.');
        }

        $selectedBalita = null;

        if ($request->filled('balita_id')) {
            $selectedBalita = Balita::with('posyandu')->findOrFail($request->input('balita_id'));
            if ($user->isKader() && $user->posyandu_id && $selectedBalita->posyandu_id !== $user->posyandu_id) {
                abort(403, 'Balita ini terdaftar di unit posyandu lain.');
            }
        }

        // Query ambil daftar balita aktif (dibatasi per posyandu jika yang login adalah kader)
        $query = Balita::where('status_aktif', true);
        if ($user->isKader() && $user->posyandu_id) {
            $query->where('posyandu_id', $user->posyandu_id);
        }

        $balitaList = $query->orderBy('nama_lengkap', 'asc')->get();

        return view('pemeriksaan.create', compact('balitaList', 'selectedBalita'));
    }

    /**
     * Simpan hasil pemeriksaan & hitung status gizi antropometri.
     */
    public function store(StorePemeriksaanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();
        $balita = Balita::findOrFail($validated['balita_id']);

        if ($user->isKader() && $user->posyandu_id && $balita->posyandu_id !== $user->posyandu_id) {
            abort(403, 'Anda hanya dapat mencatat pemeriksaan untuk balita di posyandu binaan Anda.');
        }

        try {
            // Hitung usia dalam bulan saat tanggal pemeriksaan dilakukan
            $tglLahir = Carbon::parse($balita->tanggal_lahir);
            $tglPeriksa = Carbon::parse($validated['tanggal_pemeriksaan']);
            $usiaBulan = max(0, (int) $tglLahir->diffInMonths($tglPeriksa));

            // Hitung estimasi Z-Score dan klasifikasi standar Kemenkes/WHO
            $statusGizi = AntropometriService::hitungStatus(
                $balita->jenis_kelamin,
                $usiaBulan,
                (float) $validated['berat_badan'],
                (float) $validated['tinggi_badan'],
                $validated['cara_pengukuran_tinggi']
            );

            $fotoDokumentasi = null;
            if ($request->hasFile('foto_dokumentasi')) {
                $file = $request->file('foto_dokumentasi');
                $fotoDokumentasi = 'periksa_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/pemeriksaan'), $fotoDokumentasi);
            }

            // Query INSERT hasil pemeriksaan & nilai Z-score ke tabel pemeriksaan
            $pemeriksaan = Pemeriksaan::create([
                'balita_id' => $balita->id,
                'kunjungan_posyandu_id' => $validated['kunjungan_posyandu_id'] ?? null,
                'kader_id' => Auth::id(),
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'usia_bulan' => $usiaBulan,
                'berat_badan' => $validated['berat_badan'],
                'tinggi_badan' => $validated['tinggi_badan'],
                'lingkar_kepala' => !empty($validated['lingkar_kepala']) ? $validated['lingkar_kepala'] : null,
                'lingkar_lengan_atas' => !empty($validated['lingkar_lengan_atas']) ? $validated['lingkar_lengan_atas'] : null,
                'cara_pengukuran_tinggi' => $validated['cara_pengukuran_tinggi'],
                'status_bb_u' => $statusGizi['status_bb_u'],
                'status_tb_u' => $statusGizi['status_tb_u'],
                'status_bb_tb' => $statusGizi['status_bb_tb'],
                'z_score_bb_u' => $statusGizi['z_score_bb_u'],
                'z_score_tb_u' => $statusGizi['z_score_tb_u'],
                'z_score_bb_tb' => $statusGizi['z_score_bb_tb'],
                'pemberian_vitamin_a' => $validated['pemberian_vitamin_a'] ?? 'tidak',
                'pemberian_obat_cacing' => $request->boolean('pemberian_obat_cacing'),
                'pemberian_pmt' => $request->boolean('pemberian_pmt'),
                'asi_eksklusif' => $request->boolean('asi_eksklusif'),
                'catatan_kader' => $validated['catatan_kader'] ?? null,
                'foto_dokumentasi' => $fotoDokumentasi,
            ]);

            ActivityLogger::log('create', 'pemeriksaan', "Mencatat pemeriksaan balita {$balita->nama_lengkap} oleh kader {$user->name} (Usia {$usiaBulan} bln, BB: {$validated['berat_badan']} kg, TB: {$validated['tinggi_badan']} cm).");

            return redirect()->route('balita.show', $balita)->with('success', "Pemeriksaan untuk {$balita->nama_lengkap} berhasil dicatat oleh kader {$user->name}! Status Gizi: " . $pemeriksaan->status_bb_tb_label . " (TB/U: " . $pemeriksaan->status_tb_u_label . ").");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan pemeriksaan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan halaman pratinjau & cetak Laporan Rekapitulasi Bulanan Posyandu (Standar SKDN & Stunting Kemenkes RI).
     */
    public function laporanBulanan(Request $request): View
    {
        $user = Auth::user();

        // 1. Tentukan Unit Posyandu Terpilih
        $posyanduId = $request->input('posyandu_id');
        if ($user->isKader() && $user->posyandu_id) {
            $posyanduId = $user->posyandu_id;
        }

        $posyanduList = Posyandu::orderBy('id', 'asc')->get();
        $selectedPosyandu = $posyanduId ? Posyandu::find($posyanduId) : $posyanduList->first();

        // 2. Tentukan Periode Bulan & Tahun
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }
        if ($tahun < 2020 || $tahun > 2030) {
            $tahun = (int) date('Y');
        }

        $namaBulanIndonesia = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $periodeLabel = $namaBulanIndonesia[$bulan] . ' ' . $tahun;

        // 3. Query Pemeriksaan pada Bulan & Tahun Terpilih
        $pemeriksaanQuery = Pemeriksaan::with(['balita.orangTua', 'balita.posyandu', 'kader'])
            ->whereYear('tanggal_pemeriksaan', $tahun)
            ->whereMonth('tanggal_pemeriksaan', $bulan);

        if ($selectedPosyandu) {
            $pemeriksaanQuery->whereHas('balita', function ($q) use ($selectedPosyandu) {
                $q->where('posyandu_id', $selectedPosyandu->id);
            });
        }

        $pemeriksaanList = $pemeriksaanQuery->orderBy('tanggal_pemeriksaan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // 4. Hitung Statistik Indikator SKDN (Standar Buku KIA & Kemenkes)
        $balitaBase = Balita::where('status_aktif', true);
        if ($selectedPosyandu) {
            $balitaBase->where('posyandu_id', $selectedPosyandu->id);
        }

        $totalS = (clone $balitaBase)->count();
        $totalK = (clone $balitaBase)->where('memiliki_buku_kia', true)->count();
        $totalD = $pemeriksaanList->pluck('balita_id')->unique()->count();

        $totalN = 0;
        $totalT = 0;
        $totalB = 0;

        foreach ($pemeriksaanList as $p) {
            $prevExam = Pemeriksaan::where('balita_id', $p->balita_id)
                ->where('tanggal_pemeriksaan', '<', $p->tanggal_pemeriksaan)
                ->orderBy('tanggal_pemeriksaan', 'desc')
                ->first();

            if ($prevExam) {
                $eval = AntropometriService::evaluasiPertumbuhanKms(
                    (float) $p->berat_badan,
                    (float) $prevExam->berat_badan,
                    (int) $p->usia_bulan
                );
                $p->evaluasi_kms = $eval;
                if (($eval['status'] ?? '') === 'N') {
                    $totalN++;
                } else {
                    $totalT++;
                }
            } else {
                $p->evaluasi_kms = ['status' => 'B', 'catatan' => 'Penimbangan Baru (B)'];
                $totalB++;
            }
        }

        $persenK_S = $totalS > 0 ? round(($totalK / $totalS) * 100, 1) : 0;
        $persenD_S = $totalS > 0 ? round(($totalD / $totalS) * 100, 1) : 0;
        $persenN_D = $totalD > 0 ? round(($totalN / $totalD) * 100, 1) : 0;

        $stuntingNormal = $pemeriksaanList->whereIn('status_tb_u', ['normal', 'tinggi'])->count();
        $stuntingPendek = $pemeriksaanList->where('status_tb_u', 'pendek')->count();
        $stuntingSangatPendek = $pemeriksaanList->where('status_tb_u', 'sangat_pendek')->count();
        $totalStunting = $stuntingPendek + $stuntingSangatPendek;

        $giziBaik = $pemeriksaanList->where('status_bb_tb', 'gizi_baik')->count();
        $giziKurang = $pemeriksaanList->where('status_bb_tb', 'gizi_kurang')->count();
        $giziBuruk = $pemeriksaanList->where('status_bb_tb', 'gizi_buruk')->count();
        $giziLebih = $pemeriksaanList->whereIn('status_bb_tb', ['berisiko_gizi_lebih', 'gizi_lebih', 'obesitas'])->count();

        $vitACount = $pemeriksaanList->where('pemberian_vitamin_a', '!=', 'tidak')->count();
        $obatCacingCount = $pemeriksaanList->where('pemberian_obat_cacing', true)->count();
        $pmtCount = $pemeriksaanList->where('pemberian_pmt', true)->count();

        $timKader = $selectedPosyandu ? $selectedPosyandu->kader : collect([$user]);

        return view('pemeriksaan.laporan_bulanan', compact(
            'selectedPosyandu',
            'posyanduList',
            'bulan',
            'tahun',
            'periodeLabel',
            'namaBulanIndonesia',
            'pemeriksaanList',
            'totalS',
            'totalK',
            'totalD',
            'totalN',
            'totalT',
            'totalB',
            'persenK_S',
            'persenD_S',
            'persenN_D',
            'stuntingNormal',
            'stuntingPendek',
            'stuntingSangatPendek',
            'totalStunting',
            'giziBaik',
            'giziKurang',
            'giziBuruk',
            'giziLebih',
            'vitACount',
            'obatCacingCount',
            'pmtCount',
            'timKader'
        ));
    }

    /**
     * Ekspor rekapitulasi data pemeriksaan ke format CSV native.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $filename = 'rekap_pemeriksaan_lentera_cilik_' . date('Y-m-d_His') . '.csv';

        // Query semua pemeriksaan untuk ekspor CSV (filter posyandu & bulan/tahun jika dipilih)
        $query = Pemeriksaan::with(['balita.posyandu', 'kader'])->orderBy('tanggal_pemeriksaan', 'desc');

        if ($user->isKader() && $user->posyandu_id) {
            $query->whereHas('balita', function ($q) use ($user) {
                $q->where('posyandu_id', $user->posyandu_id);
            });
        } elseif ($request->filled('posyandu_id')) {
            $posyanduId = $request->input('posyandu_id');
            $query->whereHas('balita', function ($q) use ($posyanduId) {
                $q->where('posyandu_id', $posyanduId);
            });
        }

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_pemeriksaan', $request->input('bulan'))
                  ->whereYear('tanggal_pemeriksaan', $request->input('tahun'));
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM untuk Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom CSV
            fputcsv($handle, [
                'No',
                'Nama Posyandu',
                'NIK Balita',
                'Nama Balita',
                'Jenis Kelamin',
                'Tanggal Lahir',
                'Tanggal Pemeriksaan',
                'Usia (Bulan)',
                'Berat Badan (kg)',
                'Tinggi Badan (cm)',
                'Lingkar Kepala (cm)',
                'Lingkar Lengan / LiLA (cm)',
                'Cara Ukur',
                'Status BB/U',
                'Status TB/U (Stunting)',
                'Status BB/TB (Wasting)',
                'Z-Score BB/U',
                'Z-Score TB/U',
                'Z-Score BB/TB',
                'Vitamin A',
                'Obat Cacing',
                'PMT',
                'Kader Pencatat',
            ]);

            $no = 1;
            $query->chunk(200, function ($rows) use ($handle, &$no) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $no++,
                        $row->balita?->posyandu?->nama_posyandu ?? '-',
                        $row->balita?->nik ?? '-',
                        $row->balita?->nama_lengkap ?? '-',
                        $row->balita?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                        $row->balita?->tanggal_lahir?->format('d/m/Y') ?? '-',
                        $row->tanggal_pemeriksaan?->format('d/m/Y') ?? '-',
                        $row->usia_bulan,
                        $row->berat_badan,
                        $row->tinggi_badan,
                        $row->lingkar_kepala ?? '-',
                        $row->lingkar_lengan_atas ?? '-',
                        $row->cara_pengukuran_tinggi,
                        $row->status_bb_u_label,
                        $row->status_tb_u_label,
                        $row->status_bb_tb_label,
                        $row->z_score_bb_u ?? '-',
                        $row->z_score_tb_u ?? '-',
                        $row->z_score_bb_tb ?? '-',
                        $row->pemberian_vitamin_a,
                        $row->pemberian_obat_cacing ? 'Ya' : 'Tidak',
                        $row->pemberian_pmt ? 'Ya' : 'Tidak',
                        $row->kader?->name ?? '-',
                    ]);
                }
            });

            fclose($handle);
        };

        ActivityLogger::log('export', 'pemeriksaan', 'Mengekspor rekapitulasi data pemeriksaan ke file CSV.');

        return response()->streamDownload($callback, $filename, $headers);
    }
}
