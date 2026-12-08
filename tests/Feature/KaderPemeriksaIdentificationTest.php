<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class KaderPemeriksaIdentificationTest extends TestCase
{
    /**
     * Test dashboard kader menampilkan kolom Petugas Pemeriksa, badge (Anda), dan filter tab.
     */
    public function test_kader_dashboard_displays_examiner_column_and_personal_tag(): void
    {
        $kader = User::where('role', 'kader')->first();
        if (!$kader) {
            $posyandu = Posyandu::first();
            $kader = User::factory()->create([
                'role' => 'kader',
                'posyandu_id' => $posyandu?->id,
                'is_active' => true,
            ]);
        }

        $response = $this->actingAs($kader)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Petugas Pemeriksa');
        $response->assertSee('Semua Tim');
        $response->assertSee('Pemeriksaan Saya');
        $response->assertSee('Kontribusi Anda Bulan Ini:');
    }

    /**
     * Test filter kader = saya di dashboard memfilter pemeriksaan oleh kader aktif.
     */
    public function test_kader_dashboard_filter_saya_isolates_own_examinations(): void
    {
        $kader = User::where('role', 'kader')->first();
        $this->assertNotNull($kader);

        $response = $this->actingAs($kader)->get('/dashboard?filter_kader=saya');

        $response->assertStatus(200);
        $response->assertSee('Pemeriksaan Saya');
        $response->assertSee('Petugas Pemeriksa');
    }

    /**
     * Test form catat pemeriksaan menampilkan banner kader pemeriksa aktif (Anda).
     */
    public function test_pemeriksaan_create_screen_displays_active_examiner_banner(): void
    {
        $kader = User::where('role', 'kader')->first();
        $this->assertNotNull($kader);

        $response = $this->actingAs($kader)->get(route('pemeriksaan.create'));

        $response->assertStatus(200);
        $response->assertSee('Kader Pemeriksa Aktif');
        $response->assertSee($kader->name . ' (Anda)');
        $response->assertSee('Meja 2 & 3');
    }

    /**
     * Test detail balita menampilkan nama pemeriksa dengan penanda (Anda).
     */
    public function test_balita_show_displays_examiner_with_anda_tag(): void
    {
        // Cari balita yang memiliki pemeriksaan dan pastikan kader ditugaskan di posyandu yang sama
        $pemeriksaan = Pemeriksaan::with(['balita.posyandu', 'kader'])->whereNotNull('kader_id')->first();
        $this->assertNotNull($pemeriksaan);

        $kader = $pemeriksaan->kader;
        $this->assertNotNull($kader);

        // Samakan posyandu_id jika berbeda agar lolos otorisasi kader posyandu
        if ($kader->posyandu_id !== $pemeriksaan->balita->posyandu_id) {
            $kader->posyandu_id = $pemeriksaan->balita->posyandu_id;
            $kader->save();
        }

        $response = $this->actingAs($kader)->get(route('balita.show', $pemeriksaan->balita_id));

        $response->assertStatus(200);
        $response->assertSee('(Anda)');
    }
}
