<?php

namespace Database\Seeders;

use App\Models\JenisImunisasi;
use Illuminate\Database\Seeder;

class JenisImunisasiSeeder extends Seeder
{
    /**
     * Data Master Jenis Imunisasi Dasar Lengkap Nasional (Kemenkes RI).
     */
    public function run(): void
    {
        $vaksinList = [
            [
                'kode_vaksin' => 'HB-0',
                'nama_vaksin' => 'Hepatitis B 0 (< 24 Jam)',
                'usia_wajib_bulan' => 0,
                'rentang_maksimal_bulan' => 1,
                'deskripsi' => 'Mencegah infeksi Hepatitis B yang dapat menyebabkan sirosis dan kanker hati.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'BCG',
                'nama_vaksin' => 'BCG (Bacillus Calmette-Guérin)',
                'usia_wajib_bulan' => 1,
                'rentang_maksimal_bulan' => 2,
                'deskripsi' => 'Mencegah penyakit Tuberkulosis (TBC) berat seperti meningitis TBC.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'POLIO-1',
                'nama_vaksin' => 'Polio Tetes 1 (bOPV 1)',
                'usia_wajib_bulan' => 1,
                'rentang_maksimal_bulan' => 2,
                'deskripsi' => 'Mencegah kelumpuhan akibat virus polio.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'DPT-HB-HIB-1',
                'nama_vaksin' => 'DPT-HB-Hib 1 (Pentabio 1)',
                'usia_wajib_bulan' => 2,
                'rentang_maksimal_bulan' => 3,
                'deskripsi' => 'Mencegah difteri, pertusis (batuk rejan), tetanus, hepatitis B, dan pneumonia/meningitis.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'POLIO-2',
                'nama_vaksin' => 'Polio Tetes 2 (bOPV 2)',
                'usia_wajib_bulan' => 2,
                'rentang_maksimal_bulan' => 3,
                'deskripsi' => 'Dosis lanjutan pencegahan infeksi virus polio.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'PCV-1',
                'nama_vaksin' => 'PCV 1 (Pneumokokus 1)',
                'usia_wajib_bulan' => 2,
                'rentang_maksimal_bulan' => 3,
                'deskripsi' => 'Mencegah pneumonia (radang paru) dan meningitis akibat bakteri pneumokokus.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'DPT-HB-HIB-2',
                'nama_vaksin' => 'DPT-HB-Hib 2 (Pentabio 2)',
                'usia_wajib_bulan' => 3,
                'rentang_maksimal_bulan' => 4,
                'deskripsi' => 'Dosis kedua perlindungan difteri, batuk rejan, tetanus, hepatitis B, hib.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'POLIO-3',
                'nama_vaksin' => 'Polio Tetes 3 (bOPV 3)',
                'usia_wajib_bulan' => 3,
                'rentang_maksimal_bulan' => 4,
                'deskripsi' => 'Dosis ketiga pencegahan virus polio.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'DPT-HB-HIB-3',
                'nama_vaksin' => 'DPT-HB-Hib 3 (Pentabio 3)',
                'usia_wajib_bulan' => 4,
                'rentang_maksimal_bulan' => 5,
                'deskripsi' => 'Dosis ketiga perlindungan pentabio.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'POLIO-4',
                'nama_vaksin' => 'Polio Tetes 4 (bOPV 4)',
                'usia_wajib_bulan' => 4,
                'rentang_maksimal_bulan' => 5,
                'deskripsi' => 'Dosis keempat perlindungan polio.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'IPV-1',
                'nama_vaksin' => 'Polio Suntik (IPV 1)',
                'usia_wajib_bulan' => 4,
                'rentang_maksimal_bulan' => 5,
                'deskripsi' => 'Vaksinasi polio suntik inaktif untuk kekebalan optimal.',
                'is_mandatory' => true,
            ],
            [
                'kode_vaksin' => 'MR',
                'nama_vaksin' => 'Campak-Rubella (MR)',
                'usia_wajib_bulan' => 9,
                'rentang_maksimal_bulan' => 12,
                'deskripsi' => 'Mencegah penyakit campak dan rubella (campak jerman) beserta komplikasinya.',
                'is_mandatory' => true,
            ],
        ];

        foreach ($vaksinList as $vaksin) {
            JenisImunisasi::updateOrCreate(
                ['kode_vaksin' => $vaksin['kode_vaksin']],
                $vaksin
            );
        }
    }
}
