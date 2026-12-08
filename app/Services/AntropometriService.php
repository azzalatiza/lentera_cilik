<?php

namespace App\Services;

class AntropometriService
{
    // Service perhitungan status gizi anak (Z-Score BB/U, TB/U, BB/TB & evaluasi KMS Naik/Tidak Naik) sesuai standar WHO & Permenkes No. 2/2020
    /**
     * Klasifikasi Status BB menurut Usia (BB/U) berdasarkan Z-Score
     * Rujukan: Permenkes No. 2 Tahun 2020 tentang Standar Antropometri Anak
     */
    public static function klasifikasiBbU(?float $zScore): ?string
    {
        if ($zScore === null) {
            return null;
        }

        if ($zScore < -3.0) {
            return 'berat_badan_sangat_kurang';
        }

        if ($zScore >= -3.0 && $zScore < -2.0) {
            return 'berat_badan_kurang';
        }

        if ($zScore >= -2.0 && $zScore <= 1.0) {
            return 'berat_badan_normal';
        }

        return 'risiko_berat_badan_lebih';
    }

    /**
     * Klasifikasi Status TB menurut Usia (TB/U) - Indikator Stunting
     * Rujukan: Permenkes No. 2 Tahun 2020
     */
    public static function klasifikasiTbU(?float $zScore): ?string
    {
        if ($zScore === null) {
            return null;
        }

        if ($zScore < -3.0) {
            return 'sangat_pendek';
        }

        if ($zScore >= -3.0 && $zScore < -2.0) {
            return 'pendek';
        }

        if ($zScore >= -2.0 && $zScore <= 3.0) {
            return 'normal';
        }

        return 'tinggi';
    }

    /**
     * Klasifikasi Status BB menurut TB (BB/TB) - Indikator Wasting / Gizi Akut
     * Rujukan: Permenkes No. 2 Tahun 2020
     */
    public static function klasifikasiBbTb(?float $zScore): ?string
    {
        if ($zScore === null) {
            return null;
        }

        if ($zScore < -3.0) {
            return 'gizi_buruk';
        }

        if ($zScore >= -3.0 && $zScore < -2.0) {
            return 'gizi_kurang';
        }

        if ($zScore >= -2.0 && $zScore <= 1.0) {
            return 'gizi_baik';
        }

        if ($zScore > 1.0 && $zScore <= 2.0) {
            return 'berisiko_gizi_lebih';
        }

        if ($zScore > 2.0 && $zScore <= 3.0) {
            return 'gizi_lebih';
        }

        return 'obesitas';
    }

    /**
     * Estimasi Z-score dan status gizi terintegrasi.
     * Menggunakan pendekatan median dan simpangan baku (SD) standar WHO Child Growth Standards 2006.
     * 
     * @param string $jenisKelamin 'L' atau 'P'
     * @param int $usiaBulan 0 - 60 bulan
     * @param float $beratBadan dalam kg
     * @param float $tinggiBadan dalam cm
     * @param string $caraUkur 'terlentang' atau 'berdiri'
     * @return array
     */
    public static function hitungStatus(string $jenisKelamin, int $usiaBulan, float $beratBadan, float $tinggiBadan, string $caraUkur): array
    {
        // Penyesuaian cara ukur: Anak usia < 24 bulan diukur telentang. Jika berdiri dikurangi 0.7 cm.
        // Anak usia >= 24 bulan diukur berdiri. Jika telentang dikurangi 0.7 cm.
        $tinggiDisesuaikan = $tinggiBadan;
        if ($usiaBulan < 24 && $caraUkur === 'berdiri') {
            $tinggiDisesuaikan += 0.7; // ditransformasi ke setara panjang badan telentang
        } elseif ($usiaBulan >= 24 && $caraUkur === 'terlentang') {
            $tinggiDisesuaikan -= 0.7; // ditransformasi ke setara tinggi badan berdiri
        }

        // Tabel aproksimasi median WHO Standar untuk BB/U dan TB/U
        // (Formula pendekatan kurva pertumbuhan WHO 0-60 bulan)
        $medianBb = self::getMedianBbU($jenisKelamin, $usiaBulan);
        $sdBb = self::getSdBbU($jenisKelamin, $usiaBulan);

        $zScoreBbU = null;
        if ($sdBb > 0) {
            $zScoreBbU = round(($beratBadan - $medianBb) / $sdBb, 2);
        }

        $medianTb = self::getMedianTbU($jenisKelamin, $usiaBulan);
        $sdTb = self::getSdTbU($jenisKelamin, $usiaBulan);

        $zScoreTbU = null;
        if ($sdTb > 0) {
            $zScoreTbU = round(($tinggiDisesuaikan - $medianTb) / $sdTb, 2);
        }

        // Untuk BB/TB (pendekatan rasio median terhadap tinggi)
        $medianBbBagiTb = self::getMedianBbTb($jenisKelamin, $tinggiDisesuaikan);
        $sdBbBagiTb = self::getSdBbTb($jenisKelamin, $tinggiDisesuaikan);

        $zScoreBbTb = null;
        if ($sdBbBagiTb > 0) {
            $zScoreBbTb = round(($beratBadan - $medianBbBagiTb) / $sdBbBagiTb, 2);
        }

        return [
            'z_score_bb_u' => $zScoreBbU,
            'status_bb_u' => self::klasifikasiBbU($zScoreBbU),
            'z_score_tb_u' => $zScoreTbU,
            'status_tb_u' => self::klasifikasiTbU($zScoreTbU),
            'z_score_bb_tb' => $zScoreBbTb,
            'status_bb_tb' => self::klasifikasiBbTb($zScoreBbTb),
        ];
    }

    /**
     * Rujukan kuantil standar KMS WHO (+2 SD, Median, -2 SD, -3 SD Garis Merah/BGM)
     * Rujukan: Buku KIA Kemenkes RI & WHO Child Growth Standards
     */
    public static function getWhoBbReference(string $jk, int $bulan): array
    {
        $median = self::getMedianBbU($jk, $bulan);
        $sd = self::getSdBbU($jk, $bulan);

        return [
            'plus2' => round($median + (2.0 * $sd), 2),
            'median' => round($median, 2),
            'minus2' => round($median - (2.0 * $sd), 2),
            'minus3' => round($median - (3.0 * $sd), 2),
        ];
    }

    /**
     * Rujukan kuantil standar TB/U WHO (+2 SD, Median, -2 SD Stunting, -3 SD Sangat Pendek)
     * Rujukan: Buku KIA Kemenkes RI & WHO Child Growth Standards (Panjang/Tinggi Badan menurut Usia)
     */
    public static function getWhoTbReference(string $jk, int $bulan): array
    {
        $median = self::getMedianTbU($jk, $bulan);
        $sd = self::getSdTbU($jk, $bulan);

        return [
            'plus2' => round($median + (2.0 * $sd), 1),
            'median' => round($median, 1),
            'minus2' => round($median - (2.0 * $sd), 1),
            'minus3' => round($median - (3.0 * $sd), 1),
        ];
    }

    /**
     * KBM (Kenaikan Berat Badan Minimal) standar Buku KIA Kemenkes RI (dalam kg).
     */
    public static function getKbmKg(int $usiaBulan): float
    {
        return match (true) {
            $usiaBulan <= 1 => 0.8,
            $usiaBulan === 2 => 0.9,
            $usiaBulan === 3 => 0.8,
            $usiaBulan === 4 => 0.6,
            $usiaBulan === 5 => 0.5,
            $usiaBulan === 6 => 0.4,
            $usiaBulan <= 12 => 0.3,
            default => 0.2,
        };
    }

    /**
     * Evaluasi pertumbuhan KMS (N = Naik, T = Tidak Naik) standar Kemenkes RI.
     */
    public static function evaluasiPertumbuhanKms(float $bbSekarang, float $bbSebelumnya, int $usiaBulan): array
    {
        $delta = round($bbSekarang - $bbSebelumnya, 2);
        $kbm = self::getKbmKg($usiaBulan);
        $isNaik = $delta >= $kbm;

        return [
            'code' => $isNaik ? 'N' : 'T',
            'status' => $isNaik ? 'N' : 'T',
            'label' => $isNaik ? 'Naik (N)' : 'Tidak Naik (T)',
            'delta_kg' => $delta,
            'delta_bb' => $delta,
            'delta_formatted' => ($delta >= 0 ? '+' : '') . number_format($delta, 2) . ' kg',
            'bb_sekarang' => $bbSekarang,
            'bb_sebelumnya' => $bbSebelumnya,
            'kbm_kg' => $kbm,
            'is_naik' => $isNaik,
            'keterangan' => $isNaik ? 'BB Naik Sesuai KBM' : ($delta <= 0 ? 'BB Turun/Tetap' : 'Kenaikan < KBM'),
            'catatan' => $isNaik 
                ? "Kenaikan BB (+{$delta} kg) memenuhi standar KBM minimal ({$kbm} kg)."
                : ($delta <= 0 
                    ? "Berat badan turun/tetap ({$delta} kg). Perlu perhatian dan konseling gizi." 
                    : "Kenaikan BB (+{$delta} kg) belum mencapai KBM minimal ({$kbm} kg)."),
        ];
    }

    public static function getMedianBbU(string $jk, int $bulan): float
    {
        // Rujukan Median Berat Badan WHO (kg) untuk sampel bulan terpilih dengan interpolasi
        if ($jk === 'L') {
            // Laki-laki: 0 bln=3.3, 6 bln=7.9, 12 bln=9.6, 24 bln=12.2, 36 bln=14.3, 48 bln=16.3, 60 bln=18.3
            return match (true) {
                $bulan <= 0 => 3.3,
                $bulan <= 6 => 3.3 + ($bulan * 0.77),
                $bulan <= 12 => 7.9 + (($bulan - 6) * 0.28),
                $bulan <= 24 => 9.6 + (($bulan - 12) * 0.22),
                $bulan <= 60 => 12.2 + (($bulan - 24) * 0.17),
                default => 18.3,
            };
        } else {
            // Perempuan: 0 bln=3.2, 6 bln=7.3, 12 bln=8.9, 24 bln=11.5, 36 bln=13.9, 48 bln=16.1, 60 bln=18.2
            return match (true) {
                $bulan <= 0 => 3.2,
                $bulan <= 6 => 3.2 + ($bulan * 0.68),
                $bulan <= 12 => 7.3 + (($bulan - 6) * 0.27),
                $bulan <= 24 => 8.9 + (($bulan - 12) * 0.22),
                $bulan <= 60 => 11.5 + (($bulan - 24) * 0.18),
                default => 18.2,
            };
        }
    }

    public static function getSdBbU(string $jk, int $bulan): float
    {
        // SD rata-rata BB WHO
        return $jk === 'L' ? 0.45 + ($bulan * 0.025) : 0.42 + ($bulan * 0.025);
    }

    private static function getMedianTbU(string $jk, int $bulan): float
    {
        // Rujukan Median Panjang/Tinggi Badan WHO (cm)
        if ($jk === 'L') {
            return match (true) {
                $bulan <= 0 => 49.9,
                $bulan <= 6 => 49.9 + ($bulan * 2.95),
                $bulan <= 12 => 67.6 + (($bulan - 6) * 1.35),
                $bulan <= 24 => 75.7 + (($bulan - 12) * 0.95),
                $bulan <= 60 => 87.1 + (($bulan - 24) * 0.64),
                default => 110.0,
            };
        } else {
            return match (true) {
                $bulan <= 0 => 49.1,
                $bulan <= 6 => 49.1 + ($bulan * 2.77),
                $bulan <= 12 => 65.7 + (($bulan - 6) * 1.38),
                $bulan <= 24 => 74.0 + (($bulan - 12) * 0.98),
                $bulan <= 60 => 85.7 + (($bulan - 24) * 0.65),
                default => 109.4,
            };
        }
    }

    private static function getSdTbU(string $jk, int $bulan): float
    {
        // SD rata-rata TB WHO
        return 1.8 + ($bulan * 0.04);
    }

    private static function getMedianBbTb(string $jk, float $tb): float
    {
        // Perkiraan median BB terhadap TB standar WHO
        $tb = max(45.0, min(120.0, $tb));
        return max(2.5, ($tb - 45.0) * 0.22 + 2.5);
    }

    private static function getSdBbTb(string $jk, float $tb): float
    {
        return 0.8 + (($tb - 45.0) * 0.012);
    }
}
