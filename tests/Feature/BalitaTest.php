<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalitaTest extends TestCase
{
    /**
     * Test kader dapat mendaftarkan balita baru.
     */
    public function test_kader_can_register_balita(): void
    {
        $kader = User::factory()->create([
            'role' => 'kader',
            'is_active' => true,
        ]);

        $posyandu = Posyandu::create([
            'nama_posyandu' => 'Posyandu Flamboyan 01',
            'alamat' => 'Jl. Kenanga No. 5',
            'kelurahan_desa' => 'Sukasari',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $response = $this->actingAs($kader)->post('/balita', [
            'posyandu_id' => $posyandu->id,
            'nama_lengkap' => 'Adiba Shakila',
            'nama_panggilan' => 'Adiba',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2025-05-10',
            'berat_badan_lahir' => 3.2,
            'panjang_badan_lahir' => 48.5,
        ]);

        $this->assertDatabaseHas('balita', [
            'nama_lengkap' => 'Adiba Shakila',
            'jenis_kelamin' => 'P',
        ]);
    }

    /**
     * Test validasi menolak tanggal lahir di masa depan.
     */
    public function test_validation_rejects_future_birth_date(): void
    {
        $kader = User::factory()->create([
            'role' => 'kader',
            'is_active' => true,
        ]);

        $posyandu = Posyandu::first() ?? Posyandu::create([
            'nama_posyandu' => 'Posyandu Mawar 02',
            'alamat' => 'Jl. Melati No. 1',
            'kelurahan_desa' => 'Cipaganti',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $response = $this->actingAs($kader)->post('/balita', [
            'posyandu_id' => $posyandu->id,
            'nama_lengkap' => 'Bayi Masa Depan',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2030-01-01', // Di masa depan
            'berat_badan_lahir' => 3.0,
            'panjang_badan_lahir' => 49.0,
        ]);

        $response->assertSessionHasErrors('tanggal_lahir');
    }

    /**
     * Test ekspor CSV pemeriksaan dapat diakses oleh kader.
     */
    public function test_kader_can_export_pemeriksaan_csv(): void
    {
        $kader = User::factory()->create([
            'role' => 'kader',
            'is_active' => true,
        ]);

        $response = $this->actingAs($kader)->get('/pemeriksaan/export/csv');

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }

    /**
     * Test admin dilarang membuka form catat pemeriksaan (khusus kader), tetapi bisa ekspor CSV.
     */
    public function test_admin_cannot_create_pemeriksaan_but_can_export(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Admin dilarang buka form catat
        $responseCreate = $this->actingAs($admin)->get('/pemeriksaan/catat');
        $responseCreate->assertStatus(403);

        // Admin dilarang submit form catat
        $responseStore = $this->actingAs($admin)->post('/pemeriksaan', []);
        $responseStore->assertStatus(403);

        // Admin tetap bisa ekspor CSV rekapitulasi
        $responseExport = $this->actingAs($admin)->get('/pemeriksaan/export/csv');
        $responseExport->assertStatus(200);
    }

    /**
     * Test kader dapat memfilter daftar balita menggunakan Quick Filter Tabs.
     */
    public function test_kader_can_filter_balita_by_quick_tabs(): void
    {
        $kader = User::factory()->create([
            'role' => 'kader',
            'is_active' => true,
        ]);

        $responseSemua = $this->actingAs($kader)->get('/balita?tab=semua');
        $responseSemua->assertStatus(200);
        $responseSemua->assertViewHas('totalSemua');
        $responseSemua->assertViewHas('totalBelumTimbang');
        $responseSemua->assertViewHas('totalPerhatianKhusus');
        $responseSemua->assertSee('Semua Balita');

        $responseSweeping = $this->actingAs($kader)->get('/balita?tab=belum_timbang');
        $responseSweeping->assertStatus(200);
        $responseSweeping->assertSee('Belum Ditimbang Bulan Ini (Sweeping)');

        $responsePerhatian = $this->actingAs($kader)->get('/balita?tab=perhatian_khusus');
        $responsePerhatian->assertStatus(200);
        $responsePerhatian->assertSee('Perhatian Khusus', false);
    }

    /**
     * Test kader dashboard menampilkan deteksi 2T dan agenda posyandu terdekat.
     */
    public function test_kader_dashboard_renders_with_clinical_indicators(): void
    {
        $kader = User::factory()->create([
            'role' => 'kader',
            'is_active' => true,
        ]);

        $response = $this->actingAs($kader)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('balita2T');
        $response->assertViewHas('jadwalAktif');
    }

    /**
     * Test halaman KMS balita memuat tombol cetak, breadcrumb, dan lembar pengesahan print.
     */
    public function test_balita_kms_screen_renders_with_print_and_breadcrumbs(): void
    {
        $kader = User::factory()->create([
            'role' => 'kader',
            'is_active' => true,
        ]);

        $posyandu = Posyandu::create([
            'nama_posyandu' => 'Posyandu Melati 01',
            'alamat' => 'Jl. Kenanga 12',
            'kelurahan_desa' => 'Coblong',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $balita = Balita::create([
            'posyandu_id' => $posyandu->id,
            'nama_lengkap' => 'Alisha Khairina',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2025-01-10',
            'berat_badan_lahir' => 3.1,
            'panjang_badan_lahir' => 49.0,
            'status_aktif' => true,
        ]);

        $response = $this->actingAs($kader)->get(route('balita.show', $balita));
        $response->assertStatus(200);
        $response->assertSee('Cetak Kartu KMS (PDF)');
        $response->assertSee('KARTU MENUJU SEHAT (KMS)');
        $response->assertSee('Alisha Khairina');
        $response->assertSee('Panduan Cepat: Cara Membaca Kurva KMS (3 Detik Paham)');
        $response->assertSee('Kurva KMS (Berat Badan)');
        $response->assertSee('Kurva Stunting (Tinggi Badan)');
    }

    /**
     * Test kader dapat mengakses halaman tambah jadwal posyandu dengan live preview dan quick theme selector.
     */
    public function test_kader_can_access_jadwal_create_screen_with_live_preview(): void
    {
        $posyandu = Posyandu::create([
            'nama_posyandu' => 'Posyandu Mawar 05',
            'alamat' => 'Jl. Mawar No. 10',
            'kelurahan_desa' => 'Dago',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $kader = User::factory()->create([
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($kader)->get(route('jadwal.create'));
        $response->assertStatus(200);
        $response->assertSee('Tambah Agenda Kegiatan Posyandu');
        $response->assertSee('Pilihan Cepat Tema Kegiatan Posyandu');
        $response->assertSee('Live Preview Undangan');
        $response->assertSee('Checklist Kesiapan Hari-H');
        $response->assertSee('Posyandu Mawar 05');
    }

    /**
     * Test kader dapat membuat jadwal posyandu baru.
     */
    public function test_kader_can_store_new_jadwal(): void
    {
        $posyandu = Posyandu::create([
            'nama_posyandu' => 'Posyandu Melati 03',
            'alamat' => 'Jl. Melati No. 7',
            'kelurahan_desa' => 'Coblong',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $kader = User::factory()->create([
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($kader)->post(route('jadwal.store'), [
            'posyandu_id' => $posyandu->id,
            'tema_kegiatan' => 'Penimbangan Rutin & Pemberian Vitamin A',
            'tanggal_pelaksanaan' => now()->addDays(3)->format('Y-m-d'),
            'jam_mulai' => '08:00',
            'jam_selesai' => '11:30',
            'lokasi' => 'Balai RW 05',
            'keterangan' => 'Harap membawa buku KIA dan fotokopi KK',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('jadwal_posyandu', [
            'posyandu_id' => $posyandu->id,
            'tema_kegiatan' => 'Penimbangan Rutin & Pemberian Vitamin A',
            'lokasi' => 'Balai RW 05',
        ]);
    }

    /**
     * Test halaman jadwal posyandu memfilter agenda aktif mendatang dan riwayat selesai.
     */
    public function test_jadwal_index_filters_upcoming_and_finished_tabs(): void
    {
        $posyandu = Posyandu::create([
            'nama_posyandu' => 'Posyandu Teratai 01',
            'alamat' => 'Jl. Teratai No. 1',
            'kelurahan_desa' => 'Coblong',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Jadwal masa lalu
        \App\Models\JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_pelaksanaan' => now()->subDays(5)->format('Y-m-d'),
            'jam_mulai' => '08:00',
            'jam_selesai' => '11:30',
            'tema_kegiatan' => 'Agenda Jadwal Masa Lalu Yang Selesai',
            'status' => 'terjadwal',
        ]);

        // Jadwal masa depan
        \App\Models\JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_pelaksanaan' => now()->addDays(5)->format('Y-m-d'),
            'jam_mulai' => '08:00',
            'jam_selesai' => '11:30',
            'tema_kegiatan' => 'Agenda Jadwal Mendatang Bulan Depan',
            'status' => 'terjadwal',
        ]);

        // Akses tab default (mendatang)
        $responseDefault = $this->actingAs($admin)->get(route('jadwal.index'));
        $responseDefault->assertStatus(200);
        $responseDefault->assertSee('Agenda Jadwal Mendatang Bulan Depan');
        $responseDefault->assertDontSee('Agenda Jadwal Masa Lalu Yang Selesai');
        $responseDefault->assertSee('Agenda Mendatang');
        $responseDefault->assertSee('Riwayat Selesai');

        // Akses tab selesai
        $responseSelesai = $this->actingAs($admin)->get(route('jadwal.index', ['tab' => 'selesai']));
        $responseSelesai->assertStatus(200);
        $responseSelesai->assertSee('Agenda Jadwal Masa Lalu Yang Selesai');
        $responseSelesai->assertDontSee('Agenda Jadwal Mendatang Bulan Depan');
    }
}
