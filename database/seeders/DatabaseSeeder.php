<?php

namespace Database\Seeders;

use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed initial reference data and primary admin account.
     */
    public function run(): void
    {
        // 1. Master Jenis Imunisasi Nasional Kemenkes RI
        $this->call(JenisImunisasiSeeder::class);

        // 2. Akun Administrator Utama
        User::firstOrCreate(
            ['email' => 'admin@lenteracilik.id'],
            [
                'name' => 'Administrator Lentera Cilik',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'no_hp' => '081234567890',
                'is_active' => true,
            ]
        );

        // 3. Unit Posyandu Percontohan
        Posyandu::firstOrCreate(
            ['nama_posyandu' => 'Posyandu Melati 01'],
            [
                'alamat' => 'Jl. Kenanga No. 12',
                'rt' => '001',
                'rw' => '003',
                'kelurahan_desa' => 'Sukasari',
                'kecamatan' => 'Coblong',
                'kota_kabupaten' => 'Kota Bandung',
                'nama_penanggung_jawab' => 'Ibu Rahmawati, S.Tr.Keb',
                'no_telepon' => '081234567891',
            ]
        );

        // 4. Akun Kader Posyandu Percontohan
        User::firstOrCreate(
            ['email' => 'siti.nurhaliza@lenteracilik.id'],
            [
                'name' => 'Kader Siti Nurhaliza',
                'password' => Hash::make('Kader123!'),
                'role' => 'kader',
                'posyandu_id' => 2,
                'no_hp' => '081234567892',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'rahmawati@lenteracilik.id'],
            [
                'name' => 'Kader Rahmawati, S.Tr.Keb',
                'password' => Hash::make('Kader123!'),
                'role' => 'kader',
                'posyandu_id' => 2,
                'no_hp' => '081234567891',
                'is_active' => true,
            ]
        );

        // 5. Data Uji Klinis: 20 Balita, Orang Tua, Timbang & Imunisasi per Posyandu
        $this->call(DummyDataPerPosyanduSeeder::class);

        // 6. Data Riil Pendaftaran Mandiri Orang Tua & Balita
        $this->call(ManualBalitaOrangTuaSeeder::class);
    }
}
