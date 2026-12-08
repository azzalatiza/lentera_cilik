<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeriksaan extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'pemeriksaan' di database MySQL (menyimpan hasil timbang, tinggi, & Z-score)
    protected $table = 'pemeriksaan';

    protected $fillable = [
        'balita_id',
        'kunjungan_posyandu_id',
        'kader_id',
        'tanggal_pemeriksaan',
        'usia_bulan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'lingkar_lengan_atas',
        'cara_pengukuran_tinggi',
        'status_bb_u',
        'status_tb_u',
        'status_bb_tb',
        'z_score_bb_u',
        'z_score_tb_u',
        'z_score_bb_tb',
        'pemberian_vitamin_a',
        'pemberian_obat_cacing',
        'pemberian_pmt',
        'asi_eksklusif',
        'catatan_kader',
        'foto_dokumentasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
            'usia_bulan' => 'integer',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
            'lingkar_kepala' => 'decimal:2',
            'lingkar_lengan_atas' => 'decimal:2',
            'z_score_bb_u' => 'decimal:2',
            'z_score_tb_u' => 'decimal:2',
            'z_score_bb_tb' => 'decimal:2',
            'pemberian_obat_cacing' => 'boolean',
            'pemberian_pmt' => 'boolean',
            'asi_eksklusif' => 'boolean',
        ];
    }

    /**
     * Label resmi status BB menurut Usia (Permenkes No. 2 Tahun 2020).
     */
    public function getStatusBbULabelAttribute(): string
    {
        return match ($this->status_bb_u) {
            'berat_badan_sangat_kurang' => 'Berat Badan Sangat Kurang (Severely Underweight)',
            'berat_badan_kurang' => 'Berat Badan Kurang (Underweight)',
            'berat_badan_normal' => 'Berat Badan Normal',
            'risiko_berat_badan_lebih' => 'Risiko Berat Badan Lebih',
            default => 'Belum Ditentukan',
        };
    }

    /**
     * Label resmi status TB menurut Usia (Stunting indicator).
     */
    public function getStatusTbULabelAttribute(): string
    {
        return match ($this->status_tb_u) {
            'sangat_pendek' => 'Sangat Pendek (Severely Stunted)',
            'pendek' => 'Pendek (Stunted)',
            'normal' => 'Normal',
            'tinggi' => 'Tinggi',
            default => 'Belum Ditentukan',
        };
    }

    /**
     * Label resmi status BB menurut TB (Wasting / Malnutrition indicator).
     */
    public function getStatusBbTbLabelAttribute(): string
    {
        return match ($this->status_bb_tb) {
            'gizi_buruk' => 'Gizi Buruk (Severely Wasted)',
            'gizi_kurang' => 'Gizi Kurang (Wasted)',
            'gizi_baik' => 'Gizi Baik (Normal)',
            'berisiko_gizi_lebih' => 'Berisiko Gizi Lebih (Possible Risk of Overweight)',
            'gizi_lebih' => 'Gizi Lebih (Overweight)',
            'obesitas' => 'Obesitas (Obese)',
            default => 'Belum Ditentukan',
        };
    }

    /**
     * Label ringkas status BB menurut TB (untuk badge tabel).
     */
    public function getStatusBbTbRingkasAttribute(): string
    {
        return match ($this->status_bb_tb) {
            'gizi_buruk' => 'Gizi Buruk',
            'gizi_kurang' => 'Gizi Kurang',
            'gizi_baik' => 'Gizi Baik',
            'berisiko_gizi_lebih' => 'Risiko Gizi Lebih',
            'gizi_lebih' => 'Gizi Lebih',
            'obesitas' => 'Obesitas',
            default => 'Belum Ditentukan',
        };
    }

    /**
     * Label ringkas status TB menurut Usia (untuk badge tabel).
     */
    public function getStatusTbURingkasAttribute(): string
    {
        return match ($this->status_tb_u) {
            'sangat_pendek' => 'Sangat Pendek',
            'pendek' => 'Pendek (Stunted)',
            'normal' => 'Normal',
            'tinggi' => 'Tinggi',
            default => 'Belum Ditentukan',
        };
    }

    /**
     * Label ringkas status BB menurut Usia (untuk badge tabel).
     */
    public function getStatusBbURingkasAttribute(): string
    {
        return match ($this->status_bb_u) {
            'berat_badan_sangat_kurang' => 'BB Sangat Kurang',
            'berat_badan_kurang' => 'BB Kurang',
            'berat_badan_normal' => 'BB Normal',
            'risiko_berat_badan_lebih' => 'Risiko BB Lebih',
            default => 'Belum Ditentukan',
        };
    }

    /**
     * URL Foto dokumentasi penimbangan/antropometri.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_dokumentasi) {
            if (file_exists(public_path('uploads/pemeriksaan/' . $this->foto_dokumentasi))) {
                return asset('uploads/pemeriksaan/' . $this->foto_dokumentasi);
            }
            if (file_exists(public_path('uploads/imunisasi/' . $this->foto_dokumentasi))) {
                return asset('uploads/imunisasi/' . $this->foto_dokumentasi);
            }
        }

        return null;
    }

    /**
     * Balita yang diperiksa.
     */
    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    /**
     * Kunjungan posyandu terkait.
     */
    public function kunjunganPosyandu(): BelongsTo
    {
        return $this->belongsTo(KunjunganPosyandu::class, 'kunjungan_posyandu_id');
    }

    /**
     * Kader pemeriksa.
     */
    public function kader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_id');
    }
}
