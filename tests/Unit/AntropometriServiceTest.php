<?php

namespace Tests\Unit;

use App\Services\AntropometriService;
use PHPUnit\Framework\TestCase;

class AntropometriServiceTest extends TestCase
{
    /**
     * Test klasifikasi status BB/U berdasarkan batasan standar WHO / Permenkes No. 2 Tahun 2020.
     */
    public function test_klasifikasi_bb_u(): void
    {
        $this->assertEquals('berat_badan_sangat_kurang', AntropometriService::klasifikasiBbU(-3.5));
        $this->assertEquals('berat_badan_kurang', AntropometriService::klasifikasiBbU(-2.5));
        $this->assertEquals('berat_badan_normal', AntropometriService::klasifikasiBbU(0.0));
        $this->assertEquals('berat_badan_normal', AntropometriService::klasifikasiBbU(1.0));
        $this->assertEquals('risiko_berat_badan_lebih', AntropometriService::klasifikasiBbU(1.5));
    }

    /**
     * Test klasifikasi stunting TB/U.
     */
    public function test_klasifikasi_tb_u(): void
    {
        $this->assertEquals('sangat_pendek', AntropometriService::klasifikasiTbU(-3.2));
        $this->assertEquals('pendek', AntropometriService::klasifikasiTbU(-2.5));
        $this->assertEquals('normal', AntropometriService::klasifikasiTbU(0.5));
        $this->assertEquals('tinggi', AntropometriService::klasifikasiTbU(3.5));
    }

    /**
     * Test perhitungan status anak laki-laki usia 12 bulan dengan BB dan TB normal.
     */
    public function test_hitung_status_normal(): void
    {
        $hasil = AntropometriService::hitungStatus('L', 12, 9.6, 75.7, 'terlentang');

        $this->assertIsArray($hasil);
        $this->assertArrayHasKey('z_score_bb_u', $hasil);
        $this->assertArrayHasKey('status_bb_u', $hasil);
        $this->assertArrayHasKey('z_score_tb_u', $hasil);
        $this->assertArrayHasKey('status_tb_u', $hasil);
        $this->assertEquals('berat_badan_normal', $hasil['status_bb_u']);
        $this->assertEquals('normal', $hasil['status_tb_u']);
    }

    /**
     * Test evaluasi pertumbuhan KMS standar Kemenkes RI (N/T).
     */
    public function test_evaluasi_pertumbuhan_kms(): void
    {
        // Anak usia 6 bulan naik dari 7.0 kg ke 7.5 kg (naik 0.5 kg, KBM 0.4 kg) -> Naik (N)
        $evalNaik = AntropometriService::evaluasiPertumbuhanKms(7.5, 7.0, 6);
        $this->assertEquals('N', $evalNaik['code']);
        $this->assertTrue($evalNaik['is_naik']);
        $this->assertEquals(0.5, $evalNaik['delta_kg']);

        // Anak usia 6 bulan naik dari 7.0 kg ke 7.2 kg (hanya naik 0.2 kg, KBM 0.4 kg) -> Tidak Naik (T)
        $evalKurang = AntropometriService::evaluasiPertumbuhanKms(7.2, 7.0, 6);
        $this->assertEquals('T', $evalKurang['code']);
        $this->assertFalse($evalKurang['is_naik']);

        // Anak usia 6 bulan turun dari 7.0 kg ke 6.9 kg -> Tidak Naik (T)
        $evalTurun = AntropometriService::evaluasiPertumbuhanKms(6.9, 7.0, 6);
        $this->assertEquals('T', $evalTurun['code']);
        $this->assertFalse($evalTurun['is_naik']);
    }

    /**
     * Test rujukan kuantil WHO (+2 SD, Median, -2 SD, -3 SD BGM).
     */
    public function test_rujukan_who_kms(): void
    {
        $who12L = AntropometriService::getWhoBbReference('L', 12);
        $this->assertArrayHasKey('plus2', $who12L);
        $this->assertArrayHasKey('median', $who12L);
        $this->assertArrayHasKey('minus2', $who12L);
        $this->assertArrayHasKey('minus3', $who12L);
        $this->assertGreaterThan($who12L['median'], $who12L['plus2']);
        $this->assertLessThan($who12L['median'], $who12L['minus2']);
        $this->assertLessThan($who12L['minus2'], $who12L['minus3']);
    }

    /**
     * Test rujukan kuantil TB WHO (+2 SD, Median, -2 SD Stunting, -3 SD Sangat Pendek).
     */
    public function test_rujukan_who_tb(): void
    {
        $whoTb12P = AntropometriService::getWhoTbReference('P', 12);
        $this->assertArrayHasKey('plus2', $whoTb12P);
        $this->assertArrayHasKey('median', $whoTb12P);
        $this->assertArrayHasKey('minus2', $whoTb12P);
        $this->assertArrayHasKey('minus3', $whoTb12P);
        $this->assertGreaterThan($whoTb12P['median'], $whoTb12P['plus2']);
        $this->assertLessThan($whoTb12P['median'], $whoTb12P['minus2']);
        $this->assertLessThan($whoTb12P['minus2'], $whoTb12P['minus3']);
    }
}
