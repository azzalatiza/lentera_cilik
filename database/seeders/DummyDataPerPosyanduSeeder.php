<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\JenisImunisasi;
use App\Models\KunjunganPosyandu;
use App\Models\OrangTua;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\AntropometriService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataPerPosyanduSeeder extends Seeder
{
    /**
     * Seed 10 balita & orang tua dummy per unit posyandu (5 posyandu x 10 balita = 50 dummy).
     */
    public function run(): void
    {
        // Targetkan 5 unit posyandu aktif
        $posyandus = Posyandu::whereIn('id', [1, 2, 3, 4, 5])->orderBy('id', 'asc')->get();
        if ($posyandus->count() < 5) {
            $posyandus = Posyandu::orderBy('id', 'asc')->take(5)->get();
        }

        if ($posyandus->isEmpty()) {
            $this->command->error("Tidak ada posyandu ditemukan.");
            return;
        }

        // Bersihkan HANYA data dummy seeder sebelumnya (email ortu.*@lenteracilik.id)
        // DILARANG KERAS menghapus data balita manual milik akun orang tua riil!
        $dummyUsers = User::where('email', 'like', 'ortu.%@lenteracilik.id')->get();
        foreach ($dummyUsers as $du) {
            if ($du->orangTua) {
                $ortu = $du->orangTua;
                $balitas = $ortu->balita()->get();
                foreach ($balitas as $b) {
                    // Pastikan balita ini tidak terhubung ke akun orang tua mandiri yang sah
                    $hasRealParent = $b->orangTua()
                        ->whereHas('user', fn($q) => $q->where('email', 'not like', 'ortu.%@lenteracilik.id'))
                        ->exists();

                    if (!$hasRealParent) {
                        $b->pemeriksaan()->delete();
                        $b->riwayatImunisasi()->delete();
                        $b->kunjunganPosyandu()->delete();
                        $b->orangTua()->detach();
                        $b->delete();
                    } else {
                        $b->orangTua()->detach($ortu->id);
                    }
                }
                $ortu->delete();
            }
            $du->delete();
        }

        // Hapus sisa balita dummy lawas berformat balita_dummy_ jika ada
        $orphanDummyBalitas = Balita::where('foto_profil', 'like', 'balita_dummy_%')->get();
        foreach ($orphanDummyBalitas as $odb) {
            $odb->pemeriksaan()->delete();
            $odb->riwayatImunisasi()->delete();
            $odb->kunjunganPosyandu()->delete();
            $odb->orangTua()->detach();
            $odb->delete();
        }

        $jenisImunisasiList = JenisImunisasi::orderBy('usia_wajib_bulan', 'asc')->get();

        // Koleksi 30 Nama Bayi Laki-laki (Distribusi unik per Posyandu, tanpa duplikasi nama)
        $namaBalitaLaki = [
            ['Muhammad Arkan Pratama', 'Arkan'],
            ['Ahmad Rayyan Al-Ghifari', 'Rayyan'],
            ['Kenzo Danendra Wijaya', 'Kenzo'],
            ['Muhammad Bilal Ramadhan', 'Bilal'],
            ['Daffa Ibnu Hafidz', 'Daffa'],
            ['Rafa Malik Ibrahim', 'Rafa'],
            ['Zidan Alvaro Putra', 'Zidan'],
            ['Fathir Azka Rabbani', 'Fathir'],
            ['Naufal Farel Rahardian', 'Naufal'],
            ['Ghaisan Althafandra', 'Ghaisan'],
            ['Alvaro Keenan Saputra', 'Keenan'],
            ['Arjuna Bima Perkasa', 'Arjuna'],
            ['Rizky Aditya Nugraha', 'Rizky'],
            ['Fikri Haikal Syahputra', 'Haikal'],
            ['Arsya Devan Maulana', 'Arsya'],
            ['Hanif Zaidan Al-Farizi', 'Hanif'],
            ['Arya Satria Daniswara', 'Arya'],
            ['Bintang Cahya Ramadhan', 'Bintang'],
            ['Faris Al-Ghazali', 'Faris'],
            ['Ilyas Zulfikar Rahman', 'Ilyas'],
            ['Fathan Malik Ar-Rasyid', 'Fathan'],
            ['Rayhan Daniswara', 'Rayhan'],
            ['Ghifari Altair', 'Altair'],
            ['Ihsan Fadhlurrahman', 'Ihsan'],
            ['Kenzie Hamizan', 'Kenzie'],
            ['Elvano Hafiz Pratama', 'Elvano'],
            ['Raffasya Zayn', 'Raffasya'],
            ['Ziyad Al-Farabi', 'Ziyad'],
            ['Arshaka Virendra', 'Virendra'],
            ['Danendra Bimasakti', 'Danendra'],
        ];

        // Koleksi 30 Nama Bayi Perempuan (Distribusi unik per Posyandu, tanpa duplikasi nama)
        $namaBalitaPerempuan = [
            ['Adiba Shakila Atmarini', 'Adiba'],
            ['Zhafira Nur Ramadhani', 'Zhafira'],
            ['Naura Ayudia Inara', 'Naura'],
            ['Aqeela Khadijah Putri', 'Aqeela'],
            ['Shafira Alula Zahra', 'Shafira'],
            ['Khanza Humaira Azzahra', 'Khanza'],
            ['Nadhira Syifa Amanda', 'Nadhira'],
            ['Alesha Zahra Rania', 'Alesha'],
            ['Mikayla Sabrina Putri', 'Mikayla'],
            ['Almira Noura Salsabila', 'Almira'],
            ['Zalfa Naura Kirana', 'Zalfa'],
            ['Kalyca Mezzaluna Arsy', 'Kalyca'],
            ['Rania Yasmin Azzahra', 'Rania'],
            ['Fathia Shaqueena Humaira', 'Fathia'],
            ['Safiyya Najwa Al-Habsyi', 'Najwa'],
            ['Syakira Nafeeza Putri', 'Syakira'],
            ['Aira Dwi Lestari', 'Aira'],
            ['Nabila Zahrani Althaf', 'Nabila'],
            ['Anindya Daniswara', 'Anindya'],
            ['Clara Aurelia Wijaya', 'Clara'],
            ['Hasna Salsabila', 'Hasna'],
            ['Humaira Az-Zahra', 'Maira'],
            ['Syifa Fauziah', 'Syifa'],
            ['Zahira Calista', 'Zahira'],
            ['Azzahra Khaliqa', 'Zahra'],
            ['Nayara Putri', 'Nayara'],
            ['Ghaida Naura', 'Ghaida'],
            ['Salma Azzahra', 'Salma'],
            ['Qanita Dania', 'Qanita'],
            ['Yasmin Almeera', 'Yasmin'],
        ];

        // Koleksi Nama Orang Tua
        $namaIbuList = [
            'Siti Rahmawati', 'Anisa Lestari', 'Dewi Nurhayati', 'Rina Marlina', 'Fitri Handayani',
            'Putri Anggraeni', 'Nurul Hidayah', 'Tri Wahyuni', 'Sri Mulyani', 'Eka Susanti',
            'Lina Herlina', 'Ratna Sari', 'Wulan Dari', 'Mega Puspita', 'Dian Permatasari',
            'Ayu Pratiwi', 'Novi Safitri', 'Indah Permata', 'Restu Fauziah', 'Melinda Putri',
            'Kartika Sari', 'Yuliana Rahma', 'Siti Maryam', 'Desi Ratnasari', 'Fitria Ningsih'
        ];

        $namaAyahList = [
            'Budi Santoso', 'Rahmat Hidayat', 'Agus Setiawan', 'Hendra Gunawan', 'Asep Saepudin',
            'Dedi Kusnadi', 'Fajar Nugraha', 'Rizky Ramadhan', 'Bambang Wijaya', 'Irfan Hakim',
            'Surya Darmawan', 'Denny Kurniawan', 'Andi Pratama', 'Eko Prasetyo', 'Ferry Irawan',
            'Arif Rahman', 'Bayu Saputra', 'Gilang Ramadhan', 'Yusuf Maulana', 'Doni Hermawan',
            'Hendra Saputra', 'Yogi Pratama', 'Wahyu Hidayat', 'Lukman Hakim', 'Dimas Prasetyo'
        ];

        $pekerjaanIbuList = ['Ibu Rumah Tangga', 'Guru SD', 'Bidan', 'Perawat', 'Karyawan Swasta', 'Wiraswasta', 'PNS', 'Dosen'];
        $pekerjaanAyahList = ['Karyawan Swasta', 'PNS', 'Wiraswasta', 'Teknisi IT', 'Guru', 'Pedagang', 'Mekanik', 'Pegawai BUMN'];
        $pendidikanList = ['SMA', 'D3', 'S1', 'S2'];
        $golDarahList = ['A', 'B', 'AB', 'O'];

        $globalCounter = 1;

        foreach ($posyandus as $pIndex => $posyandu) {
            $this->command->info("Memproses Posyandu: {$posyandu->nama_posyandu} (ID: {$posyandu->id})...");

            // Cari tim kader bertugas di posyandu ini (mendukung multi-kader kolaboratif)
            $kaderTeam = User::where('role', 'kader')->where('posyandu_id', $posyandu->id)->get();
            if ($kaderTeam->isEmpty()) {
                $kaderTeam = User::where('role', 'kader')->get();
            }
            $kader = $kaderTeam->first();

            // Cari atau buat jadwal posyandu untuk posyandu ini
            $jadwalAktif = JadwalPosyandu::where('posyandu_id', $posyandu->id)->first();
            if (!$jadwalAktif) {
                $jadwalAktif = JadwalPosyandu::create([
                    'posyandu_id' => $posyandu->id,
                    'tanggal_pelaksanaan' => Carbon::now()->addDays(random_int(2, 7)),
                    'jam_mulai' => '08:00:00',
                    'jam_selesai' => '11:30:00',
                    'lokasi' => $posyandu->alamat ?? 'Balai RW',
                    'tema_kegiatan' => 'Penimbangan Rutin & Pemberian Vitamin A Balita',
                    'status' => 'terjadwal',
                    'keterangan' => 'Pelayanan antropometri Meja 1-5, konsultasi gizi, dan imunisasi rutin.',
                ]);
            }

            // Generate TEPAT 10 balita & orang tua per posyandu (5 laki-laki + 5 perempuan)
            for ($i = 0; $i < 10; $i++) {
                $isLaki = ($i % 2 === 0);
                if ($isLaki) {
                    $lakiIdx = ($pIndex * 5) + (int)($i / 2);
                    $namaPair = $namaBalitaLaki[$lakiIdx % count($namaBalitaLaki)];
                } else {
                    $perempuanIdx = ($pIndex * 5) + (int)($i / 2);
                    $namaPair = $namaBalitaPerempuan[$perempuanIdx % count($namaBalitaPerempuan)];
                }

                $namaLengkap = $namaPair[0];
                $namaPanggilan = $namaPair[1];
                $jk = $isLaki ? 'L' : 'P';

                // Variasi usia balita (2 sampai 38 bulan)
                $usiaBulanTarget = ($i * 4) + 2;
                $tanggalLahir = Carbon::now()->subMonths($usiaBulanTarget)->subDays(random_int(1, 20));

                $parentIdx = ($pIndex * 10) + $i;
                $namaIbu = $namaIbuList[$parentIdx % count($namaIbuList)];
                $namaAyah = $namaAyahList[$parentIdx % count($namaAyahList)];

                // Identitas Unik
                $emailOrtu = 'ortu.' . strtolower(str_replace(' ', '', $namaPanggilan)) . '.' . $posyandu->id . '.' . $globalCounter . '@lenteracilik.id';
                $noHp = '0812' . str_pad((string)($globalCounter * 1234 + 5678), 8, '0', STR_PAD_LEFT);
                $noKK = '3273' . str_pad((string)($posyandu->id * 100000 + $i * 1000 + 123), 12, '0', STR_PAD_LEFT);
                $nikIbu = '3273' . str_pad((string)($posyandu->id * 200000 + $i * 1000 + 456), 12, '0', STR_PAD_LEFT);
                $nikAyah = '3273' . str_pad((string)($posyandu->id * 300000 + $i * 1000 + 789), 12, '0', STR_PAD_LEFT);
                $nikBalita = '3273' . str_pad((string)($posyandu->id * 400000 + $i * 1000 + $globalCounter), 12, '0', STR_PAD_LEFT);

                // 1. Buat User Orang Tua
                $userOrtu = User::create([
                    'name' => 'Bunda ' . $namaIbu,
                    'email' => $emailOrtu,
                    'password' => Hash::make('password123'),
                    'role' => 'orang_tua',
                    'no_hp' => $noHp,
                    'is_active' => true,
                ]);

                // 2. Buat Data Orang Tua
                $rtStr = str_pad((string)(($i % 5) + 1), 2, '0', STR_PAD_LEFT);
                $rwStr = str_pad((string)(($i % 4) + 1), 2, '0', STR_PAD_LEFT);
                $orangTua = OrangTua::create([
                    'user_id' => $userOrtu->id,
                    'no_kartu_keluarga' => $noKK,
                    'nik_ayah' => $nikAyah,
                    'nama_ayah' => $namaAyah,
                    'pekerjaan_ayah' => $pekerjaanAyahList[$i % count($pekerjaanAyahList)],
                    'nik_ibu' => $nikIbu,
                    'nama_ibu' => $namaIbu,
                    'pekerjaan_ibu' => $pekerjaanIbuList[$i % count($pekerjaanIbuList)],
                    'pendidikan_terakhir_ibu' => $pendidikanList[$i % count($pendidikanList)],
                    'no_hp' => $noHp,
                    'alamat_domisili' => 'Jl. ' . ($posyandu->kelurahan_desa ?? 'Sukasari') . ' Blok ' . chr(65 + ($i % 6)) . ' No. ' . ($i + 1),
                    'rt' => $rtStr,
                    'rw' => $rwStr,
                ]);

                // 3. Pasangkan foto profil balita asli (real human baby) sesuai usia & jenis kelamin
                if ($jk === 'L') {
                    if ($usiaBulanTarget <= 3) {
                        $fotoProfilFile = 'real_newborn_swaddle.jpg';
                    } elseif ($usiaBulanTarget <= 11) {
                        $fotoProfilFile = 'real_baby_boy_6m.jpg';
                    } elseif ($usiaBulanTarget <= 23) {
                        $fotoProfilFile = ($i % 4 === 0) ? 'real_toddler_boy_12m.jpg' : 'real_toddler_boy_18m.jpg';
                    } elseif ($usiaBulanTarget <= 35) {
                        $fotoProfilFile = ($i % 4 === 0) ? 'real_toddler_boy_18m.jpg' : 'real_preschool_boy_36m.jpg';
                    } else {
                        $fotoProfilFile = 'real_preschool_boy_36m.jpg';
                    }
                } else {
                    if ($usiaBulanTarget <= 3) {
                        $fotoProfilFile = ($i % 4 === 1) ? 'real_newborn_girl_1m.jpg' : 'real_newborn_swaddle.jpg';
                    } elseif ($usiaBulanTarget <= 11) {
                        $fotoProfilFile = 'real_baby_girl_6m.jpg';
                    } elseif ($usiaBulanTarget <= 23) {
                        $fotoProfilFile = 'real_toddler_girl_dress.jpg';
                    } elseif ($usiaBulanTarget <= 35) {
                        $fotoProfilFile = 'real_toddler_girl_30m.jpg';
                    } else {
                        $fotoProfilFile = 'real_preschool_girl_48m.jpg';
                    }
                }

                // 4. Buat Data Balita
                $bbLahir = 2.80 + (($i % 6) * 0.18);
                $tbLahir = 48.00 + (($i % 5) * 0.80);
                $lkLahir = 33.00 + (($i % 4) * 0.50);

                $catatanList = [
                    'Lahir cukup bulan secara spontan, inisiasi menyusu dini berhasil.',
                    'ASI eksklusif lancar, aktif bergerak dan responsif.',
                    'Pertumbuhan optimal, nafsu makan baik, suka protein hewani.',
                    'Diberikan ASI dan MP-ASI homemade gizi seimbang.',
                    'Riwayat alergi dingin ringan, kondisi umum sehat dan lincah.',
                    'Rutin minum vitamin A dan obat cacing sesuai jadwal posyandu.',
                ];

                $balita = Balita::create([
                    'posyandu_id' => $posyandu->id,
                    'nik' => $nikBalita,
                    'no_kartu_keluarga' => $noKK,
                    'nama_lengkap' => $namaLengkap,
                    'nama_panggilan' => $namaPanggilan,
                    'foto_profil' => $fotoProfilFile,
                    'jenis_kelamin' => $jk,
                    'tempat_lahir' => $posyandu->kota_kabupaten ?? 'Bandung',
                    'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                    'anak_ke' => ($i % 3) + 1,
                    'berat_badan_lahir' => $bbLahir,
                    'panjang_badan_lahir' => $tbLahir,
                    'lingkar_kepala_lahir' => $lkLahir,
                    'golongan_darah' => $golDarahList[$i % count($golDarahList)],
                    'memiliki_buku_kia' => true,
                    'status_aktif' => true,
                    'catatan_khusus' => $catatanList[$i % count($catatanList)],
                ]);

                // 5. Hubungkan Balita ke Orang Tua
                $balita->orangTua()->attach($orangTua->id, [
                    'hubungan' => 'ibu_kandung',
                    'is_primary_contact' => true,
                ]);

                // 6. Hubungkan ke Jadwal Posyandu (Presensi Kehadiran)
                // 7 balita berstatus hadir, 3 balita menunggu kehadiran
                if ($i < 7) {
                    KunjunganPosyandu::firstOrCreate(
                        [
                            'jadwal_posyandu_id' => $jadwalAktif->id,
                            'balita_id' => $balita->id,
                        ],
                        [
                            'kader_id' => $kader?->id,
                            'waktu_kehadiran' => Carbon::now()->subMinutes(random_int(10, 180)),
                            'status_kehadiran' => 'hadir',
                            'keluhan_awal' => $i === 2 ? 'Batuk pilek ringan 2 hari' : null,
                        ]
                    );
                }

                // 7. Pemeriksaan Antropometri & Tumbuh Kembang (Meja 2 & 3)
                // 8 balita memiliki riwayat timbang lengkap, 2 balita belum timbang bulan ini (untuk tab sweeping)
                if ($i < 8) {
                    $jumlahPemeriksaan = min(4, max(1, (int)($usiaBulanTarget / 4) + 1));

                    // Pola skenario klinis:
                    // Balita $i === 3: Skenario Klinis 2T Nyata (2 kali berturut-turut BB turun)
                    $isScenario2T = ($i === 3);
                    // Balita $i === 1: Skenario Klinis Stunting (TB/U Pendek < -2 SD)
                    $isScenarioStunting = ($i === 1);
                    // Balita $i === 2: Skenario Klinis Wasting (BB/TB Gizi Kurang < -2 SD)
                    $isScenarioWasting = ($i === 2);

                    $prevWeight = $bbLahir;
                    for ($m = $jumlahPemeriksaan - 1; $m >= 0; $m--) {
                        $pUsiaBulan = max(1, $usiaBulanTarget - ($m * 2));
                        $tglPeriksa = Carbon::now()->subMonths($m * 2)->subDays(random_int(1, 5));

                        // Median standar WHO untuk usia ini
                        $medianBb = AntropometriService::getMedianBbU($jk, $pUsiaBulan);
                        $sdBb = AntropometriService::getSdBbU($jk, $pUsiaBulan);

                        if ($isScenario2T) {
                            // Berat badan turun atau tidak naik di 2 sesi terakhir
                            if ($m <= 1) {
                                $currentBb = max(3.5, $prevWeight - 0.15); // Turun!
                            } else {
                                $currentBb = $medianBb - ($sdBb * 0.5);
                            }
                            $currentTb = 50 + ($pUsiaBulan * 1.5);
                        } elseif ($isScenarioStunting) {
                            // Pendek (TB/U < -2 SD)
                            $currentBb = $medianBb - ($sdBb * 0.8);
                            $currentTb = 47 + ($pUsiaBulan * 1.05); // TB rendah
                        } elseif ($isScenarioWasting) {
                            // Gizi Kurang (BB rendah dibanding TB)
                            $currentBb = $medianBb - ($sdBb * 2.2);
                            $currentTb = 50 + ($pUsiaBulan * 1.6);
                        } else {
                            // Normal ideal
                            $currentBb = $medianBb + ($sdBb * 0.2);
                            $currentTb = 50 + ($pUsiaBulan * 1.7);
                        }

                        $currentBb = round($currentBb, 2);
                        $currentTb = round($currentTb, 1);
                        $prevWeight = $currentBb;
                        $caraUkur = ($pUsiaBulan < 24) ? 'terlentang' : 'berdiri';

                        // Hitung z-score dan klasifikasi resmi dengan AntropometriService
                        $statusGizi = AntropometriService::hitungStatus($jk, $pUsiaBulan, $currentBb, $currentTb, $caraUkur);

                        // Vitamin A
                        $vitA = 'tidak';
                        if (in_array(Carbon::parse($tglPeriksa)->month, [2, 8])) {
                            $vitA = ($pUsiaBulan >= 12) ? 'merah' : (($pUsiaBulan >= 6) ? 'biru' : 'tidak');
                        }

                        // Variasi foto dokumentasi pemeriksaan & penimbangan sesuai usia dan tindakan
                        if ($vitA !== 'tidak' && ($i % 3 === 0)) {
                            $docFoto = 'doc_vitamin_a_kapsul.jpg';
                        } elseif ($pUsiaBulan < 12) {
                            $fotoBayiList = [
                                'doc_timbang_bayi_digital.jpg',
                                'doc_ukur_panjang_infantometer.jpg',
                                'doc_ukur_lingkar_kepala.jpg',
                                'pemeriksaan_posyandu_asli_1.jpg',
                            ];
                            $docFoto = $fotoBayiList[($i + $m) % count($fotoBayiList)];
                        } else {
                            $fotoBalitaList = [
                                'doc_timbang_balita_berdiri.jpg',
                                'doc_ukur_tinggi_stadiometer.jpg',
                                'doc_ukur_lila_posyandu.jpg',
                                'doc_pemeriksaan_timbang.jpg',
                                'pemeriksaan_posyandu_asli_2.jpg',
                            ];
                            $docFoto = $fotoBalitaList[($i + $m) % count($fotoBalitaList)];
                        }

                        $petugasPemeriksa = $kaderTeam[($i + $m) % $kaderTeam->count()];

                        Pemeriksaan::create([
                            'balita_id' => $balita->id,
                            'kunjungan_posyandu_id' => null,
                            'kader_id' => $petugasPemeriksa?->id,
                            'tanggal_pemeriksaan' => $tglPeriksa->format('Y-m-d'),
                            'usia_bulan' => $pUsiaBulan,
                            'berat_badan' => $currentBb,
                            'tinggi_badan' => $currentTb,
                            'lingkar_kepala' => round(34 + ($pUsiaBulan * 0.35), 1),
                            'lingkar_lengan_atas' => round(11.5 + ($pUsiaBulan * 0.15), 1),
                            'cara_pengukuran_tinggi' => $caraUkur,
                            'status_bb_u' => $statusGizi['status_bb_u'],
                            'status_tb_u' => $statusGizi['status_tb_u'],
                            'status_bb_tb' => $statusGizi['status_bb_tb'],
                            'z_score_bb_u' => $statusGizi['z_score_bb_u'],
                            'z_score_tb_u' => $statusGizi['z_score_tb_u'],
                            'z_score_bb_tb' => $statusGizi['z_score_bb_tb'],
                            'pemberian_vitamin_a' => $vitA,
                            'pemberian_obat_cacing' => ($pUsiaBulan >= 12),
                            'pemberian_pmt' => ($isScenarioStunting || $isScenarioWasting || $isScenario2T),
                            'asi_eksklusif' => ($pUsiaBulan <= 6),
                            'catatan_kader' => $isScenario2T 
                                ? 'Peringatan 2T: BB 2 kali tidak naik. Diberikan konseling MP-ASI & rujukan Puskesmas.' 
                                : ($isScenarioStunting ? 'Pantau tinggi badan, berikan PMT protein hewani (telur & ikan).' : 'Tumbuh kembang optimal sesuai kurva WHO.'),
                            'foto_dokumentasi' => $docFoto,
                        ]);
                    }
                }

                // 8. Riwayat Imunisasi Balita
                // Berikan vaksin yang usianya sudah terlewati
                $vaksinEligible = $jenisImunisasiList->filter(fn($v) => $v->usia_wajib_bulan <= $usiaBulanTarget);
                $imunisasiIndex = 1;
                foreach ($vaksinEligible as $vaksin) {
                    if ($i % 7 === 0 && $vaksin->usia_wajib_bulan == $usiaBulanTarget) {
                        continue; // Biarkan jatuh tempo bulan ini
                    }

                    $tglVaksin = Carbon::parse($tanggalLahir)->addMonths($vaksin->usia_wajib_bulan)->addDays(random_int(2, 10));
                    if ($tglVaksin->isFuture()) {
                        $tglVaksin = Carbon::now();
                    }

                    // Variasi foto bukti imunisasi sesuai jenis vaksinasi Kemenkes
                    $namaVaksin = strtolower($vaksin->nama_vaksin ?? '');
                    if (str_contains($namaVaksin, 'polio') && str_contains($namaVaksin, 'tetes')) {
                        $docImunisasi = 'doc_imunisasi_polio_tetes.jpg';
                    } elseif (str_contains($namaVaksin, 'campak') || str_contains($namaVaksin, 'mr')) {
                        $docImunisasi = 'doc_vaksin_campak_lengan.jpg';
                    } else {
                        $koleksiFotoVaksinSuntik = [
                            'doc_imunisasi_suntik_paha.jpg',
                            'doc_penyiapan_vaksin_syringe.jpg',
                            'doc_vaksin_carrier_coldbox.jpg',
                            'doc_imunisasi_vit_a.jpg',
                        ];
                        $docImunisasi = $koleksiFotoVaksinSuntik[($imunisasiIndex + $i) % count($koleksiFotoVaksinSuntik)];
                    }
                    $imunisasiIndex++;

                    $petugasVaksin = $kaderTeam[($imunisasiIndex + $i) % $kaderTeam->count()];

                    $balita->riwayatImunisasi()->create([
                        'jenis_imunisasi_id' => $vaksin->id,
                        'kunjungan_posyandu_id' => null,
                        'petugas_id' => $petugasVaksin?->id,
                        'tanggal_imunisasi' => $tglVaksin->format('Y-m-d'),
                        'usia_saat_vaksin_bulan' => $vaksin->usia_wajib_bulan,
                        'nomor_batch_vaksin' => 'BIO-' . Carbon::parse($tglVaksin)->year . '-' . sprintf('%03d', random_int(10, 999)) . 'A',
                        'status' => 'diberikan',
                        'catatan_kipi' => 'Kondisi anak pasca vaksinasi baik, tidak ada KIPI berat.',
                        'foto_dokumentasi' => $docImunisasi,
                    ]);
                }

                $globalCounter++;
            }
        }

        $this->command->info("Selesai! Sebanyak " . ($globalCounter - 1) . " Balita dan Orang Tua baru berhasil ditambahkan (10 balita per posyandu).");
    }
}
