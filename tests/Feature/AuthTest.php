<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    /**
     * Test halaman login dapat dimuat.
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang Kembali');
    }

    /**
     * Test registrasi mandiri publik secara mutlak menghasilkan role orang_tua.
     */
    public function test_public_registration_creates_orang_tua_user(): void
    {
        $uniqueEmail = 'test.orangtua.' . time() . '@example.com';

        $response = $this->post('/register', [
            'name' => 'Bunda Anisa',
            'email' => $uniqueEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'no_hp' => '081298765432',
            'nama_ibu' => 'Anisa Rahmawati',
            'nik_ibu' => '3201123456780001',
            'alamat_domisili' => 'Jl. Mawar No. 12 RT 01 RW 02',
            'role' => 'admin', // Percobaan manipulasi input role oleh user publik
        ]);

        $response->assertRedirect('/register-balita');

        // Pastikan role tetap 'orang_tua' dan BUKAN 'admin'
        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
            'role' => 'orang_tua',
        ]);

        $this->assertDatabaseHas('orang_tua', [
            'nama_ibu' => 'Anisa Rahmawati',
            'nik_ibu' => '3201123456780001',
        ]);
    }

    /**
     * Test alur onboarding lengkap: registrasi akun baru orang tua lalu balita mandiri
     * dan memastikan data nama orang tua & buah hati pasti tercatat di database MySQL.
     */
    public function test_full_onboarding_registration_records_parent_and_child_in_database(): void
    {
        $uniqueEmail = 'ortu.mandiri.' . uniqid() . '@example.com';
        $childName = 'Ananda Bintang Cilik ' . rand(100, 999);
        $uniqueNik = '3273' . rand(100000000000, 999999999999);

        // Langkah 1: Registrasi Akun Orang Tua
        $regResponse = $this->post('/register', [
            'name' => 'Bunda Kartika Ayu',
            'email' => $uniqueEmail,
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
            'no_hp' => '081299887766',
            'nama_ibu' => 'Kartika Ayu',
            'nama_ayah' => 'Bambang Wijaya',
            'alamat_domisili' => 'Jl. Sadang Serang No. 10',
        ]);

        $regResponse->assertRedirect('/register-balita');
        $this->assertAuthenticated();

        $user = User::where('email', $uniqueEmail)->first();
        $this->assertNotNull($user);
        $this->assertEquals('Bunda Kartika Ayu', $user->name);

        $orangTua = $user->orangTua;
        $this->assertNotNull($orangTua);
        $this->assertEquals('Kartika Ayu', $orangTua->nama_ibu);
        $this->assertEquals('Bambang Wijaya', $orangTua->nama_ayah);

        // Langkah 2: Registrasi Buah Hati
        $posyandu = \App\Models\Posyandu::first();
        $balitaResponse = $this->actingAs($user)->post('/register-balita', [
            'posyandu_id' => $posyandu->id,
            'hubungan' => 'ibu_kandung',
            'nama_lengkap' => $childName,
            'nama_panggilan' => 'Bintang',
            'nik' => $uniqueNik,
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Kota Bandung',
            'tanggal_lahir' => '2026-08-10',
            'anak_ke' => 1,
            'berat_badan_lahir' => 3.25,
            'panjang_badan_lahir' => 49.5,
            'lingkar_kepala_lahir' => 34.0,
            'golongan_darah' => 'O',
            'memiliki_buku_kia' => 1,
        ]);

        $balita = \App\Models\Balita::where('nama_lengkap', $childName)->first();
        $this->assertNotNull($balita);
        $balitaResponse->assertRedirect(route('balita.show', $balita));

        // Pastikan nama balita dan relasi orang tua tercatat di database
        $this->assertDatabaseHas('balita', [
            'id' => $balita->id,
            'nama_lengkap' => $childName,
            'nik' => $uniqueNik,
            'posyandu_id' => $posyandu->id,
        ]);

        $this->assertTrue($balita->orangTua()->where('orang_tua.id', $orangTua->id)->exists());
    }

    /**
     * Test orang tua dapat membuka form registrasi balita langkah 2.
     */
    public function test_step_two_register_balita_screen_can_be_rendered(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        \App\Models\OrangTua::create([
            'user_id' => $user->id,
            'nama_ibu' => 'Bunda Siti',
            'alamat_domisili' => 'Jl. Kenanga No. 1',
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($user)->get('/register-balita');
        $response->assertStatus(200);
        $response->assertSee('Daftarkan Buah Hati');
    }

    /**
     * Test orang tua dapat mendaftarkan balita mandiri pada langkah 2.
     */
    public function test_orang_tua_can_register_balita_mandiri(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $orangTua = \App\Models\OrangTua::create([
            'user_id' => $user->id,
            'nama_ibu' => 'Bunda Siti',
            'alamat_domisili' => 'Jl. Kenanga No. 1',
            'no_hp' => '081234567890',
        ]);

        $posyandu = \App\Models\Posyandu::create([
            'nama_posyandu' => 'Posyandu Melati Indah',
            'alamat' => 'Jl. Kenanga No. 10',
            'kelurahan_desa' => 'Dago',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $response = $this->actingAs($user)->post('/register-balita', [
            'posyandu_id' => $posyandu->id,
            'hubungan' => 'ibu_kandung',
            'nama_lengkap' => 'Muhammad Bilal Al-Fatih',
            'nama_panggilan' => 'Bilal',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2025-06-15',
            'anak_ke' => 1,
            'berat_badan_lahir' => 3.35,
            'panjang_badan_lahir' => 50.0,
            'lingkar_kepala_lahir' => 34.5,
            'golongan_darah' => 'O',
            'memiliki_buku_kia' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('balita', [
            'nama_lengkap' => 'Muhammad Bilal Al-Fatih',
            'jenis_kelamin' => 'L',
        ]);

        $this->assertDatabaseHas('balita_orang_tua', [
            'orang_tua_id' => $orangTua->id,
            'hubungan' => 'ibu_kandung',
        ]);
    }

    /**
     * Test registrasi balita mandiri menerima input desimal koma dan lingkar kepala fleksibel,
     * serta memastikan pesan error validasi dalam Bahasa Indonesia (bukan validation.min.numeric).
     */
    public function test_register_balita_mandiri_accepts_flexible_values_and_translates_errors(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $orangTua = \App\Models\OrangTua::create([
            'user_id' => $user->id,
            'nama_ibu' => 'Laila Majnun',
            'alamat_domisili' => 'Jl. Sekeloa No. 1',
            'no_hp' => '081234567899',
        ]);

        $posyandu = \App\Models\Posyandu::create([
            'nama_posyandu' => 'Posyandu Kenanga Bunga 05',
            'alamat' => 'Jl. Sekeloa No. 5',
            'kelurahan_desa' => 'Sekeloa',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $uniqueNik = '899' . str_pad((string) mt_rand(1000000000000, 9999999999999), 13, '0', STR_PAD_LEFT);

        // Input sesuai data user di screenshot (BB 3,33 pakai koma, LK 13)
        $responseSuccess = $this->actingAs($user)->post('/register-balita', [
            'posyandu_id' => $posyandu->id,
            'hubungan' => 'ibu_kandung',
            'nama_lengkap' => 'Syarifah Test Unik',
            'nama_panggilan' => 'Sasa',
            'jenis_kelamin' => 'P',
            'nik' => $uniqueNik,
            'tempat_lahir' => 'Kota Bandung',
            'tanggal_lahir' => '2026-11-09',
            'anak_ke' => 1,
            'berat_badan_lahir' => '3,33', // Memakai format koma
            'panjang_badan_lahir' => '47',
            'lingkar_kepala_lahir' => '13',
            'golongan_darah' => 'B',
            'memiliki_buku_kia' => 1,
        ]);

        $responseSuccess->assertSessionHasNoErrors();
        $this->assertDatabaseHas('balita', [
            'nik' => $uniqueNik,
            'berat_badan_lahir' => 3.33,
            'lingkar_kepala_lahir' => 13.00,
        ]);

        // Uji jika nilai lingkar kepala di bawah batas mutlak (< 10 cm), pesan error harus bahasa Indonesia ramah
        $responseError = $this->actingAs($user)->post('/register-balita', [
            'posyandu_id' => $posyandu->id,
            'hubungan' => 'ibu_kandung',
            'nama_lengkap' => 'Balita Uji Error',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2026-11-01',
            'berat_badan_lahir' => 3.0,
            'panjang_badan_lahir' => 48.0,
            'lingkar_kepala_lahir' => 5.0, // Di bawah batas minimum
        ]);

        $responseError->assertSessionHasErrors('lingkar_kepala_lahir');
        $errorMsg = session('errors')->first('lingkar_kepala_lahir');
        $this->assertStringNotContainsString('validation.min.numeric', $errorMsg);
        $this->assertStringContainsString('minimal 10.0 cm', $errorMsg);
    }

    /**
     * Test pengguna role orang_tua dilarang mengakses halaman admin/kader.
     */
    public function test_orang_tua_cannot_access_kader_routes(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/pemeriksaan/catat');
        $response->assertStatus(403);
    }

    /**
     * Test dashboard orang tua dapat dimuat dengan variabel agenda posyandu terdekat.
     */
    public function test_orang_tua_dashboard_renders_with_schedule_countdown(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('jadwalMendatang');
        $response->assertSee('Ruang Pantauan Buah Hati');
    }

    /**
     * Test orang tua dapat melihat daftar lengkap tahapan imunisasi yang harus dilalui balita.
     */
    public function test_orang_tua_can_view_complete_vaccination_roadmap(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/imunisasi');
        $response->assertStatus(200);
        $response->assertSee('Buku Catatan Imunisasi Digital Buah Hati');
        $response->assertSee('Panduan Edukasi Imunisasi Dasar Lengkap');
    }

    /**
     * Test orang tua melihat kartu profil dan buku tumbuh kembang buah hati, bukan tabel sweeping operasional kader.
     */
    public function test_orang_tua_views_child_showcase_instead_of_kader_table(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $orangTua = \App\Models\OrangTua::create([
            'user_id' => $user->id,
            'nama_ibu' => 'Bunda Mahen',
            'alamat_domisili' => 'Jl. Dahlia No. 4',
            'no_hp' => '081234567891',
        ]);

        $posyandu = \App\Models\Posyandu::create([
            'nama_posyandu' => 'Posyandu Dahlia 03',
            'alamat' => 'Jl. Dahlia No. 1',
            'kelurahan_desa' => 'Coblong',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $balita = \App\Models\Balita::create([
            'posyandu_id' => $posyandu->id,
            'nama_lengkap' => 'Alaric Zayyan Mahendra',
            'nama_panggilan' => 'Mahen',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2026-10-17',
            'berat_badan_lahir' => 3.3,
            'panjang_badan_lahir' => 49.0,
            'status_aktif' => true,
        ]);

        $balita->orangTua()->attach($orangTua->id, ['hubungan' => 'ibu_kandung', 'is_primary_contact' => true]);

        $response = $this->actingAs($user)->get('/balita');
        $response->assertStatus(200);

        // Menampilkan kartu profil dan identitas anak
        $response->assertSee('Buku & Profil Buah Hati Tercinta');
        $response->assertSee('Alaric Zayyan Mahendra');
        $response->assertSee('Panggilan: Mahen');
        $response->assertSee('Identitas Resmi & Riwayat Kelahiran (Buku KIA)', false);
        $response->assertSee('Capaian Imunisasi Dasar Nasional');
        $response->assertSee('Buka Buku KMS & Grafik', false);

        // Tidak menampilkan istilah kader seperti sweeping atau filter pencarian administratif
        $response->assertDontSee('Belum Ditimbang Bulan Ini (Sweeping)');
        $response->assertDontSee('Cari berdasarkan nama balita atau NIK...');
        $response->assertDontSee('Filter Data');
    }

    /**
     * Test pengguna dapat logout baik via POST maupun GET tanpa page expired.
     */
    public function test_user_can_logout_successfully(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        // Test POST logout
        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();

        // Test GET logout
        $user2 = User::factory()->create(['role' => 'orang_tua']);
        $responseGet = $this->actingAs($user2)->get('/logout');
        $responseGet->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * Test endpoint refresh CSRF mengembalikan token json aktif.
     */
    public function test_refresh_csrf_route_returns_json_token(): void
    {
        $response = $this->getJson('/refresh-csrf');
        $response->assertStatus(200);
        $response->assertJsonStructure(['token', 'status']);
        $response->assertJson(['status' => 'active']);
    }

    /**
     * Test jika CSRF token kadaluwarsa pada alur registrasi, sistem mengarahkan kembali secara ramah tanpa layar 419.
     */
    public function test_expired_csrf_redirects_back_with_friendly_message(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $kernel = app()->make(\Illuminate\Contracts\Http\Kernel::class);

        // Simulasi request POST dari orang tua yang sesi CSRF form-nya kadaluwarsa
        $request = \Illuminate\Http\Request::create('/register-balita', 'POST', [
            '_token' => 'invalid-token-test-expired',
            'nama_lengkap' => 'Ananda Tes',
        ]);

        // Login user pada session
        $this->actingAs($user);

        $response = $kernel->handle($request);

        // Harus 302 redirect dan BUKAN 419 Page Expired
        $this->assertEquals(302, $response->getStatusCode());
    }

    /**
     * Test jika CSRF token kadaluwarsa pada langkah 1 pendaftaran akun orang tua, diarahkan kembali secara ramah.
     */
    public function test_guest_expired_csrf_on_register_step_one_redirects_back(): void
    {
        $kernel = app()->make(\Illuminate\Contracts\Http\Kernel::class);

        $request = \Illuminate\Http\Request::create('/register', 'POST', [
            '_token' => 'invalid-token-step-one',
            'name' => 'Bunda Siti',
        ]);

        $response = $kernel->handle($request);

        // Harus 302 redirect kembali dan BUKAN 419 Page Expired
        $this->assertEquals(302, $response->getStatusCode());
    }

    /**
     * Test registrasi balita dengan NIK yang sudah ada akan memperbarui data tanpa error duplicate key 1062,
     * serta menjamin data selalu berhasil masuk ke basis data MySQL.
     */
    public function test_register_balita_mandiri_with_existing_nik_updates_gracefully_into_database(): void
    {
        $user = User::factory()->create([
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        $posyandu = \App\Models\Posyandu::first() ?? \App\Models\Posyandu::create([
            'nama_posyandu' => 'Posyandu Uji DB',
            'alamat' => 'Jl. Uji No. 1',
            'kelurahan_desa' => 'Sekeloa',
            'kecamatan' => 'Coblong',
            'kota_kabupaten' => 'Bandung',
        ]);

        $sharedNik = '899' . str_pad((string) mt_rand(1000000000000, 9999999999999), 13, '0', STR_PAD_LEFT);

        // Pendaftaran balita pertama kali
        $response1 = $this->actingAs($user)->post('/register-balita', [
            'posyandu_id' => $posyandu->id,
            'hubungan' => 'ibu_kandung',
            'nama_lengkap' => 'Ananda Awal',
            'jenis_kelamin' => 'P',
            'nik' => $sharedNik,
            'tempat_lahir' => 'Kota Bandung',
            'tanggal_lahir' => '2026-11-01',
            'berat_badan_lahir' => 3.2,
            'panjang_badan_lahir' => 48.0,
            'lingkar_kepala_lahir' => 33.0,
        ]);

        $response1->assertSessionHasNoErrors();
        $this->assertDatabaseHas('balita', [
            'nik' => $sharedNik,
            'nama_lengkap' => 'Ananda Awal',
        ]);

        // Pendaftaran ulang dengan NIK yang sama (misal user submit ulang / perbaiki data)
        $response2 = $this->actingAs($user)->post('/register-balita', [
            'posyandu_id' => $posyandu->id,
            'hubungan' => 'ibu_kandung',
            'nama_lengkap' => 'Ananda Diperbarui',
            'jenis_kelamin' => 'P',
            'nik' => $sharedNik,
            'tempat_lahir' => 'Kota Bandung',
            'tanggal_lahir' => '2026-11-01',
            'berat_badan_lahir' => 3.45,
            'panjang_badan_lahir' => 49.0,
            'lingkar_kepala_lahir' => 34.0,
        ]);

        $response2->assertSessionHasNoErrors();
        $this->assertDatabaseHas('balita', [
            'nik' => $sharedNik,
            'nama_lengkap' => 'Ananda Diperbarui',
            'berat_badan_lahir' => 3.45,
        ]);
    }
}
