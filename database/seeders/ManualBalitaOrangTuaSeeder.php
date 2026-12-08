<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\OrangTua;
use App\Models\Pemeriksaan;
use App\Models\RiwayatImunisasi;
use App\Services\AntropometriService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManualBalitaOrangTuaSeeder extends Seeder
{
    /**
     * Pastikan seluruh balita mandiri milik orang tua riil terdaftar & terlindungi.
     */
    public function run(): void
    {
        $balitaData = [
            [
                'nama_lengkap' => 'Adiba Shakila',
                'nama_panggilan' => 'Adiba',
                'nik' => '3273000000000001',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 1,
                'tanggal_lahir' => '2025-05-10',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.2,
                'panjang_badan_lahir' => 48.5,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_toddler_girl_dress.jpg',
                'orang_tua_id' => null,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-10-29 09:39:17',
                        'usia_bulan' => 17,
                        'berat_badan' => 10.75,
                        'tinggi_badan' => 82.5,
                        'lingkar_kepala' => 46.0,
                        'lingkar_lengan_atas' => 15.0,
                        'cara_pengukuran_tinggi' => 'terlentang',
                        'kader_id' => 9,
                        'catatan_kader' => 'Pertumbuhan sangat baik, motorik aktif dan responsif.',
                    ]
                ],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'raisa ogya',
                'nama_panggilan' => 'raisa',
                'nik' => '3273000000000008',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 3,
                'tanggal_lahir' => '2024-09-10',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.1,
                'panjang_badan_lahir' => 48.0,
                'lingkar_kepala_lahir' => 33.5,
                'foto_profil' => 'real_toddler_girl_30m.jpg',
                'orang_tua_id' => 6,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-11-12 08:42:53',
                        'usia_bulan' => 26,
                        'berat_badan' => 12.0,
                        'tinggi_badan' => 87.5,
                        'lingkar_kepala' => 46.5,
                        'lingkar_lengan_atas' => 15.0,
                        'cara_pengukuran_tinggi' => 'berdiri',
                        'kader_id' => 99,
                        'catatan_kader' => 'Status gizi baik, nafsu makan stabil.',
                    ]
                ],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Cantik Kartika',
                'nama_panggilan' => 'Cantik',
                'nik' => '3273000000000009',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 2,
                'tanggal_lahir' => '2026-01-20',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.2,
                'panjang_badan_lahir' => 49.0,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_baby_girl_6m.jpg',
                'orang_tua_id' => 14,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-10-22 07:31:42',
                        'usia_bulan' => 9,
                        'berat_badan' => 10.20,
                        'tinggi_badan' => 85.0,
                        'lingkar_kepala' => 44.0,
                        'lingkar_lengan_atas' => 14.5,
                        'cara_pengukuran_tinggi' => 'terlentang',
                        'kader_id' => 13,
                        'catatan_kader' => 'Balita tumbuh pesat dan sehat.',
                    ]
                ],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 12,
                        'tanggal_imunisasi' => '2026-10-22 07:35:30',
                        'usia_saat_vaksin_bulan' => 9,
                        'petugas_id' => 13,
                        'nomor_batch_vaksin' => 'MR-2026-081',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Tidak ada reaksi KIPI setelah observasi 30 menit.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Nadya Assyifa',
                'nama_panggilan' => 'Nadya',
                'nik' => '3273000000000017',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 2,
                'tanggal_lahir' => '2026-09-01',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.3,
                'panjang_badan_lahir' => 49.5,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_newborn_girl_1m.jpg',
                'orang_tua_id' => 27,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-11-03 20:12:21',
                        'usia_bulan' => 2,
                        'berat_badan' => 5.1,
                        'tinggi_badan' => 57.1,
                        'lingkar_kepala' => 38.0,
                        'lingkar_lengan_atas' => 12.5,
                        'cara_pengukuran_tinggi' => 'terlentang',
                        'kader_id' => 9,
                        'catatan_kader' => 'Kenaikan berat badan memuaskan (N).',
                    ]
                ],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Lisa Arashi',
                'nama_panggilan' => 'Lisa',
                'nik' => '3273000000000018',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 2,
                'tanggal_lahir' => '2026-09-29',
                'tempat_lahir' => 'Pematangsiantar',
                'berat_badan_lahir' => 3.0,
                'panjang_badan_lahir' => 48.0,
                'lingkar_kepala_lahir' => 33.5,
                'foto_profil' => 'real_newborn_girl_1m.jpg',
                'orang_tua_id' => 28,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-10-29 09:44:03',
                        'usia_bulan' => 1,
                        'berat_badan' => 3.5,
                        'tinggi_badan' => 53.0,
                        'lingkar_kepala' => 37.0,
                        'lingkar_lengan_atas' => 11.5,
                        'cara_pengukuran_tinggi' => 'terlentang',
                        'kader_id' => 13,
                        'catatan_kader' => 'Bayi aktif, refleks menyusu kuat.',
                    ]
                ],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 3,
                        'tanggal_imunisasi' => '2026-10-29 02:17:38',
                        'usia_saat_vaksin_bulan' => 1,
                        'petugas_id' => 13,
                        'nomor_batch_vaksin' => 'bOPV-2026-01',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Bayi tenang, tidak ada keluhan.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Niscala',
                'nama_panggilan' => 'Niscala',
                'nik' => '3273000000000019',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 1,
                'tanggal_lahir' => '2026-04-15',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.2,
                'panjang_badan_lahir' => 49.0,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_baby_girl_6m.jpg',
                'orang_tua_id' => 29,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Alaric Zayyan Mahendra',
                'nama_panggilan' => 'Mahen',
                'nik' => '8947645263756769',
                'jenis_kelamin' => 'L',
                'posyandu_id' => 3,
                'tanggal_lahir' => '2026-10-17',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.4,
                'panjang_badan_lahir' => 50.0,
                'lingkar_kepala_lahir' => 34.5,
                'foto_profil' => 'real_newborn_swaddle.jpg',
                'orang_tua_id' => 30,
                'pemeriksaan' => [],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 1,
                        'tanggal_imunisasi' => '2026-11-12 07:50:50',
                        'usia_saat_vaksin_bulan' => 0,
                        'petugas_id' => 102,
                        'nomor_batch_vaksin' => 'HB0-2026-11',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Penyuntikan imunisasi dasar neonatal aman terkendali.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Sherina Hanum',
                'nama_panggilan' => 'Sherina',
                'nik' => '3273000000000021',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 3,
                'tanggal_lahir' => '2026-10-05',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.2,
                'panjang_badan_lahir' => 49.0,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_newborn_girl_1m.jpg',
                'orang_tua_id' => 31,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-11-12 08:45:25',
                        'usia_bulan' => 1,
                        'berat_badan' => 4.5,
                        'tinggi_badan' => 54.0,
                        'lingkar_kepala' => 37.5,
                        'lingkar_lengan_atas' => 12.0,
                        'cara_pengukuran_tinggi' => 'terlentang',
                        'kader_id' => 99,
                        'catatan_kader' => 'Pertumbuhan normal sesuai kurva WHO.',
                    ]
                ],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 1,
                        'tanggal_imunisasi' => '2026-11-05 07:56:22',
                        'usia_saat_vaksin_bulan' => 0,
                        'petugas_id' => 99,
                        'nomor_batch_vaksin' => 'HB0-2026-10',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Kondisi bayi pasca vaksinasi stabil.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Angeline',
                'nama_panggilan' => 'Angeline',
                'nik' => '3273000000000022',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 4,
                'tanggal_lahir' => '2026-11-01',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.9,
                'panjang_badan_lahir' => 57.1,
                'lingkar_kepala_lahir' => 35.0,
                'foto_profil' => 'real_newborn_girl_1m.jpg',
                'orang_tua_id' => 32,
                'pemeriksaan' => [
                    [
                        'tanggal_pemeriksaan' => '2026-11-05 08:08:52',
                        'usia_bulan' => 0,
                        'berat_badan' => 3.9,
                        'tinggi_badan' => 57.1,
                        'lingkar_kepala' => 35.0,
                        'lingkar_lengan_atas' => 11.0,
                        'cara_pengukuran_tinggi' => 'terlentang',
                        'kader_id' => 100,
                        'catatan_kader' => 'Bayi baru lahir sehat dan bugar.',
                    ]
                ],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 1,
                        'tanggal_imunisasi' => '2026-11-05 08:05:03',
                        'usia_saat_vaksin_bulan' => 0,
                        'petugas_id' => 100,
                        'nomor_batch_vaksin' => 'HB0-2026-10',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Imunisasi HB0 diberikan kurang dari 24 jam pertama.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Baskara Aiden',
                'nama_panggilan' => 'Baskara',
                'nik' => '3273000000000023',
                'jenis_kelamin' => 'L',
                'posyandu_id' => 1,
                'tanggal_lahir' => '2026-11-03',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.3,
                'panjang_badan_lahir' => 49.5,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_newborn_swaddle.jpg',
                'orang_tua_id' => 33,
                'pemeriksaan' => [],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 1,
                        'tanggal_imunisasi' => '2026-11-05 08:30:32',
                        'usia_saat_vaksin_bulan' => 0,
                        'petugas_id' => 98,
                        'nomor_batch_vaksin' => 'HB0-2026-10',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Tidak ada komplikasi pasca penyuntikan.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Miranda rivandira',
                'nama_panggilan' => 'Miranda',
                'nik' => '3273000000000024',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 3,
                'tanggal_lahir' => '2026-11-10',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.1,
                'panjang_badan_lahir' => 48.5,
                'lingkar_kepala_lahir' => 33.5,
                'foto_profil' => 'real_newborn_girl_1m.jpg',
                'orang_tua_id' => 34,
                'pemeriksaan' => [],
                'imunisasi' => [
                    [
                        'jenis_imunisasi_id' => 1,
                        'tanggal_imunisasi' => '2026-11-12 08:39:28',
                        'usia_saat_vaksin_bulan' => 0,
                        'petugas_id' => 99,
                        'nomor_batch_vaksin' => 'HB0-2026-11',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Vaksinasi HB0 berjalan lancar.',
                    ]
                ]
            ],
            [
                'nama_lengkap' => 'Zareen Almeera Qanita',
                'nama_panggilan' => 'Zareen',
                'nik' => '3273000000000025',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 5,
                'tanggal_lahir' => '2026-08-15',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.0,
                'panjang_badan_lahir' => 48.0,
                'lingkar_kepala_lahir' => 33.5,
                'foto_profil' => 'real_baby_girl_6m.jpg',
                'orang_tua_id' => 35,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Arshaka Raziq Arsyad',
                'nama_panggilan' => 'Arshaka',
                'nik' => '3273000000000026',
                'jenis_kelamin' => 'L',
                'posyandu_id' => 5,
                'tanggal_lahir' => '2026-05-10',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.4,
                'panjang_badan_lahir' => 50.0,
                'lingkar_kepala_lahir' => 34.5,
                'foto_profil' => 'real_baby_boy_6m.jpg',
                'orang_tua_id' => 36,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Zayn Arka Hafidz',
                'nama_panggilan' => 'Zayn',
                'nik' => '3273000000000027',
                'jenis_kelamin' => 'L',
                'posyandu_id' => 2,
                'tanggal_lahir' => '2025-11-12',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.3,
                'panjang_badan_lahir' => 49.0,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_toddler_boy_12m.jpg',
                'orang_tua_id' => 37,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Naelisha Aurelle',
                'nama_panggilan' => 'Naelisha',
                'nik' => '3273000000000028',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 4,
                'tanggal_lahir' => '2025-05-10',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.1,
                'panjang_badan_lahir' => 48.5,
                'lingkar_kepala_lahir' => 33.5,
                'foto_profil' => 'real_toddler_girl_dress.jpg',
                'orang_tua_id' => 38,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Alzein Emir Hafidz',
                'nama_panggilan' => 'Alzein',
                'nik' => '3273000000000029',
                'jenis_kelamin' => 'L',
                'posyandu_id' => 3,
                'tanggal_lahir' => '2024-11-12',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.5,
                'panjang_badan_lahir' => 50.5,
                'lingkar_kepala_lahir' => 35.0,
                'foto_profil' => 'real_toddler_boy_18m.jpg',
                'orang_tua_id' => 39,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Zafeya Aleena',
                'nama_panggilan' => 'Zafeya',
                'nik' => '3273000000000030',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 3,
                'tanggal_lahir' => '2023-11-12',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.2,
                'panjang_badan_lahir' => 49.0,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'real_preschool_girl_48m.jpg',
                'orang_tua_id' => 40,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Aira Nabila',
                'nama_panggilan' => 'aira',
                'nik' => '8947645263756763',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 1,
                'tanggal_lahir' => '2026-11-01',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.3,
                'panjang_badan_lahir' => 49.0,
                'lingkar_kepala_lahir' => 34.0,
                'foto_profil' => 'balita_1794561680_6af6d690b6902.jpg',
                'orang_tua_id' => 63,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Arkananta Daniswara',
                'nama_panggilan' => 'Arka',
                'nik' => '3273000000000050',
                'jenis_kelamin' => 'L',
                'posyandu_id' => 1,
                'tanggal_lahir' => '2026-03-15',
                'tempat_lahir' => 'Bandung',
                'berat_badan_lahir' => 3.4,
                'panjang_badan_lahir' => 50.0,
                'lingkar_kepala_lahir' => 34.5,
                'foto_profil' => 'real_baby_boy_6m.jpg',
                'orang_tua_id' => 50,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Syarifah Hanum',
                'nama_panggilan' => 'Hanum',
                'nik' => '8997645263756741',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 5,
                'tanggal_lahir' => '2026-11-08',
                'tempat_lahir' => 'Kota Bandung',
                'berat_badan_lahir' => 3.33,
                'panjang_badan_lahir' => 47.00,
                'lingkar_kepala_lahir' => 12.00,
                'foto_profil' => 'balita_1794797203_6afa6e9325c15.jpg',
                'orang_tua_id' => 702,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
            [
                'nama_lengkap' => 'Naila Masli',
                'nama_panggilan' => 'naila',
                'nik' => '8947645263758899',
                'jenis_kelamin' => 'P',
                'posyandu_id' => 4,
                'tanggal_lahir' => '2026-10-31',
                'tempat_lahir' => 'Kota Bandung',
                'berat_badan_lahir' => 3.34,
                'panjang_badan_lahir' => 47.44,
                'lingkar_kepala_lahir' => 29.20,
                'foto_profil' => 'balita_1794801828_6afa80a4691e1.jpg',
                'orang_tua_id' => 761,
                'pemeriksaan' => [],
                'imunisasi' => []
            ],
        ];

        DB::transaction(function () use ($balitaData) {
            foreach ($balitaData as $item) {
                $balita = Balita::where('nama_lengkap', $item['nama_lengkap'])->first();
                if (!$balita) {
                    $balita = Balita::create([
                        'posyandu_id' => $item['posyandu_id'],
                        'nama_lengkap' => $item['nama_lengkap'],
                        'nama_panggilan' => $item['nama_panggilan'],
                        'nik' => $item['nik'],
                        'jenis_kelamin' => $item['jenis_kelamin'],
                        'tempat_lahir' => $item['tempat_lahir'],
                        'tanggal_lahir' => $item['tanggal_lahir'],
                        'berat_badan_lahir' => $item['berat_badan_lahir'],
                        'panjang_badan_lahir' => $item['panjang_badan_lahir'],
                        'lingkar_kepala_lahir' => $item['lingkar_kepala_lahir'],
                        'golongan_darah' => 'O',
                        'memiliki_buku_kia' => true,
                        'status_aktif' => true,
                        'foto_profil' => $item['foto_profil'],
                    ]);
                } else {
                    $balita->update([
                        'foto_profil' => $item['foto_profil'],
                        'posyandu_id' => $item['posyandu_id'],
                        'nik' => $item['nik'],
                    ]);
                }

                if (!empty($item['orang_tua_id'])) {
                    $ortu = OrangTua::find($item['orang_tua_id']);
                    if ($ortu && !$balita->orangTua()->where('orang_tua.id', $ortu->id)->exists()) {
                        $balita->orangTua()->attach($ortu->id, [
                            'hubungan' => 'ibu_kandung',
                            'is_primary_contact' => true,
                        ]);
                    }
                }

                foreach ($item['pemeriksaan'] as $pem) {
                    $exists = Pemeriksaan::where('balita_id', $balita->id)
                        ->where('tanggal_pemeriksaan', $pem['tanggal_pemeriksaan'])
                        ->exists();
                    if (!$exists) {
                        $status = AntropometriService::hitungStatus(
                            $balita->jenis_kelamin,
                            $pem['usia_bulan'],
                            $pem['berat_badan'],
                            $pem['tinggi_badan'],
                            $pem['cara_pengukuran_tinggi']
                        );

                        Pemeriksaan::create([
                            'balita_id' => $balita->id,
                            'kader_id' => $pem['kader_id'],
                            'tanggal_pemeriksaan' => $pem['tanggal_pemeriksaan'],
                            'usia_bulan' => $pem['usia_bulan'],
                            'berat_badan' => $pem['berat_badan'],
                            'tinggi_badan' => $pem['tinggi_badan'],
                            'lingkar_kepala' => $pem['lingkar_kepala'],
                            'lingkar_lengan_atas' => $pem['lingkar_lengan_atas'],
                            'cara_pengukuran_tinggi' => $pem['cara_pengukuran_tinggi'],
                            'status_bb_u' => $status['status_bb_u'],
                            'status_tb_u' => $status['status_tb_u'],
                            'status_bb_tb' => $status['status_bb_tb'],
                            'z_score_bb_u' => $status['z_score_bb_u'],
                            'z_score_tb_u' => $status['z_score_tb_u'],
                            'z_score_bb_tb' => $status['z_score_bb_tb'],
                            'pemberian_vitamin_a' => 'tidak',
                            'pemberian_obat_cacing' => false,
                            'pemberian_pmt' => false,
                            'asi_eksklusif' => true,
                            'catatan_kader' => $pem['catatan_kader'],
                            'foto_dokumentasi' => $pem['foto_dokumentasi'] ?? (($pem['usia_bulan'] ?? 12) < 12 ? 'doc_timbang_bayi_digital.jpg' : 'doc_timbang_balita_berdiri.jpg'),
                        ]);
                    }
                }

                foreach ($item['imunisasi'] as $imu) {
                    $exists = RiwayatImunisasi::where('balita_id', $balita->id)
                        ->where('jenis_imunisasi_id', $imu['jenis_imunisasi_id'])
                        ->exists();
                    if (!$exists) {
                        RiwayatImunisasi::create([
                            'balita_id' => $balita->id,
                            'jenis_imunisasi_id' => $imu['jenis_imunisasi_id'],
                            'petugas_id' => $imu['petugas_id'],
                            'tanggal_imunisasi' => $imu['tanggal_imunisasi'],
                            'usia_saat_vaksin_bulan' => $imu['usia_saat_vaksin_bulan'],
                            'nomor_batch_vaksin' => $imu['nomor_batch_vaksin'],
                            'status' => $imu['status'],
                            'catatan_kipi' => $imu['catatan_kipi'],
                            'foto_dokumentasi' => $imu['foto_dokumentasi'] ?? 'doc_imunisasi_suntik_paha.jpg',
                        ]);
                    }
                }
            }
        });
    }
}

