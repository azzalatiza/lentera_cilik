<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\JenisImunisasi;
use App\Models\OrangTua;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;
use App\Models\RiwayatImunisasi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoDocumentationTest extends TestCase
{
    /**
     * Test kader dapat mendaftarkan balita disertai foto profil.
     */
    public function test_kader_can_register_balita_with_profile_photo(): void
    {
        $posyandu = Posyandu::first() ?? Posyandu::create([
            'nama_posyandu' => 'Posyandu Test',
            'alamat' => 'Jl. Test No. 1',
            'rt' => '01',
            'rw' => '02',
            'kelurahan_desa' => 'Test',
            'kecamatan' => 'Test',
            'kota_kabupaten' => 'Test',
            'penanggung_jawab' => 'Ketua Test',
            'kontak_telp' => '08123456789',
        ]);

        $kader = User::factory()->create([
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'is_active' => true,
        ]);

        $photo = UploadedFile::fake()->create('balita_test.jpg', 50, 'image/jpeg');

        $response = $this->actingAs($kader)->post('/balita', [
            'posyandu_id' => $posyandu->id,
            'nama_lengkap' => 'Balita Uji Foto',
            'nama_panggilan' => 'Uji',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2026-01-10',
            'berat_badan_lahir' => 3.2,
            'panjang_badan_lahir' => 49.0,
            'foto_profil' => $photo,
        ]);

        $response->assertRedirect();
        
        $balita = Balita::where('nama_lengkap', 'Balita Uji Foto')->first();
        $this->assertNotNull($balita);
        $this->assertNotNull($balita->foto_profil);
        $this->assertFileExists(public_path('uploads/balita/' . $balita->foto_profil));

        // Bersihkan file uji
        if (file_exists(public_path('uploads/balita/' . $balita->foto_profil))) {
            @unlink(public_path('uploads/balita/' . $balita->foto_profil));
        }
    }

    /**
     * Test kader dapat mencatat pemeriksaan dengan foto bukti timbang.
     */
    public function test_kader_can_store_pemeriksaan_with_documentation_photo(): void
    {
        $posyandu = Posyandu::first();
        $kader = User::factory()->create([
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'is_active' => true,
        ]);

        $balita = Balita::where('posyandu_id', $posyandu->id)->first();
        if (!$balita) {
            $balita = Balita::create([
                'posyandu_id' => $posyandu->id,
                'nama_lengkap' => 'Anak Test Periksa',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2026-01-01',
                'berat_badan_lahir' => 3.1,
                'panjang_badan_lahir' => 48.0,
            ]);
        }

        $photo = UploadedFile::fake()->create('bukti_timbang.jpg', 50, 'image/jpeg');

        $response = $this->actingAs($kader)->post('/pemeriksaan', [
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => '2026-11-01',
            'berat_badan' => 9.5,
            'tinggi_badan' => 75.0,
            'cara_pengukuran_tinggi' => 'terlentang',
            'foto_dokumentasi' => $photo,
        ]);

        $response->assertRedirect();

        $pemeriksaan = Pemeriksaan::where('balita_id', $balita->id)->latest('id')->first();
        $this->assertNotNull($pemeriksaan);
        $this->assertNotNull($pemeriksaan->foto_dokumentasi);
        $this->assertFileExists(public_path('uploads/pemeriksaan/' . $pemeriksaan->foto_dokumentasi));

        // Bersihkan file uji
        if (file_exists(public_path('uploads/pemeriksaan/' . $pemeriksaan->foto_dokumentasi))) {
            @unlink(public_path('uploads/pemeriksaan/' . $pemeriksaan->foto_dokumentasi));
        }
    }

    /**
     * Test kader dapat mencatat imunisasi dengan foto bukti vaksinasi.
     */
    public function test_kader_can_store_imunisasi_with_documentation_photo(): void
    {
        $posyandu = Posyandu::first();
        $kader = User::factory()->create([
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'is_active' => true,
        ]);

        $balita = Balita::where('posyandu_id', $posyandu->id)->first();
        $vaksin = JenisImunisasi::first();

        $photo = UploadedFile::fake()->create('bukti_vaksin.jpg', 50, 'image/jpeg');

        $response = $this->actingAs($kader)->post('/imunisasi/riwayat', [
            'balita_id' => $balita->id,
            'jenis_imunisasi_id' => $vaksin->id,
            'tanggal_imunisasi' => '2026-11-01',
            'status' => 'diberikan',
            'nomor_batch_vaksin' => 'B-TEST-001',
            'foto_dokumentasi' => $photo,
        ]);

        $response->assertRedirect();

        $riwayat = RiwayatImunisasi::where('balita_id', $balita->id)
            ->where('nomor_batch_vaksin', 'B-TEST-001')
            ->first();

        $this->assertNotNull($riwayat);
        $this->assertNotNull($riwayat->foto_dokumentasi);
        $this->assertFileExists(public_path('uploads/imunisasi/' . $riwayat->foto_dokumentasi));

        // Bersihkan file uji
        if (file_exists(public_path('uploads/imunisasi/' . $riwayat->foto_dokumentasi))) {
            @unlink(public_path('uploads/imunisasi/' . $riwayat->foto_dokumentasi));
        }
    }

    /**
     * Test seluruh foto dokumentasi timbang dan imunisasi yang tercatat di database
     * memiliki file fisik asli di uploads dan resolve secara benar via foto_url.
     */
    public function test_all_pemeriksaan_and_imunisasi_documentation_photos_exist_and_resolve(): void
    {
        $pemeriksaans = Pemeriksaan::whereNotNull('foto_dokumentasi')->get();
        $this->assertNotEmpty($pemeriksaans);
        foreach ($pemeriksaans as $p) {
            $this->assertNotNull($p->foto_url);
            $this->assertTrue(
                file_exists(public_path('uploads/pemeriksaan/' . $p->foto_dokumentasi)) ||
                file_exists(public_path('uploads/imunisasi/' . $p->foto_dokumentasi)),
                "Berkas foto pemeriksaan {$p->foto_dokumentasi} tidak ditemukan di disk."
            );
        }

        $imunisasis = RiwayatImunisasi::whereNotNull('foto_dokumentasi')->get();
        $this->assertNotEmpty($imunisasis);
        foreach ($imunisasis as $imu) {
            $this->assertNotNull($imu->foto_url);
            $this->assertTrue(
                file_exists(public_path('uploads/imunisasi/' . $imu->foto_dokumentasi)) ||
                file_exists(public_path('uploads/pemeriksaan/' . $imu->foto_dokumentasi)),
                "Berkas foto imunisasi {$imu->foto_dokumentasi} tidak ditemukan di disk."
            );
        }
    }
}
