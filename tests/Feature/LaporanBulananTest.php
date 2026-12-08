<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\Posyandu;
use App\Models\User;
use Tests\TestCase;

class LaporanBulananTest extends TestCase
{
    /**
     * Test kader dapat mengakses halaman Laporan Bulanan Posyandu.
     */
    public function test_kader_can_access_laporan_bulanan(): void
    {
        $kader = User::where('role', 'kader')->first();
        $this->assertNotNull($kader);

        $response = $this->actingAs($kader)->get(route('pemeriksaan.laporan_bulanan'));

        $response->assertStatus(200);
        $response->assertSee('Laporan Hasil Penimbangan Bulanan Balita');
        $response->assertSee('Indikator SKDN');
        $response->assertSee('Deteksi Stunting');
        $response->assertSee('Mengetahui');
        $response->assertSee('Bidan Pembina Wilayah');
    }

    /**
     * Test filter bulan dan tahun pada laporan bulanan.
     */
    public function test_laporan_bulanan_filter_bulan_dan_tahun(): void
    {
        $kader = User::where('role', 'kader')->first();
        $this->assertNotNull($kader);

        $response = $this->actingAs($kader)->get(route('pemeriksaan.laporan_bulanan', [
            'bulan' => 11,
            'tahun' => 2026,
        ]));

        $response->assertStatus(200);
        $response->assertSee('NOVEMBER 2026');
    }

    /**
     * Test admin dapat mengakses laporan bulanan seluruh posyandu.
     */
    public function test_admin_can_access_laporan_bulanan(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        }

        $posyandu = Posyandu::first();

        $response = $this->actingAs($admin)->get(route('pemeriksaan.laporan_bulanan', [
            'posyandu_id' => $posyandu->id,
            'bulan' => 11,
            'tahun' => 2026,
        ]));

        $response->assertStatus(200);
        $response->assertSee($posyandu->nama_posyandu);
    }
}

