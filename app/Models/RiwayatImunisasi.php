<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatImunisasi extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'riwayat_imunisasi' di database MySQL
    protected $table = 'riwayat_imunisasi';

    protected $fillable = [
        'balita_id',
        'jenis_imunisasi_id',
        'kunjungan_posyandu_id',
        'petugas_id',
        'tanggal_imunisasi',
        'usia_saat_vaksin_bulan',
        'nomor_batch_vaksin',
        'status',
        'catatan_kipi',
        'foto_dokumentasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_imunisasi' => 'date',
            'usia_saat_vaksin_bulan' => 'integer',
        ];
    }

    /**
     * Balita penerima vaksin.
     */
    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    /**
     * Master jenis vaksin yang diberikan.
     */
    public function jenisImunisasi(): BelongsTo
    {
        return $this->belongsTo(JenisImunisasi::class, 'jenis_imunisasi_id');
    }

    /**
     * Kunjungan posyandu saat vaksin diberikan.
     */
    public function kunjunganPosyandu(): BelongsTo
    {
        return $this->belongsTo(KunjunganPosyandu::class, 'kunjungan_posyandu_id');
    }

    /**
     * Kader / Tenaga kesehatan pelaksana imunisasi.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * URL Foto bukti/dokumentasi vaksinasi.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_dokumentasi) {
            if (file_exists(public_path('uploads/imunisasi/' . $this->foto_dokumentasi))) {
                return asset('uploads/imunisasi/' . $this->foto_dokumentasi);
            }
            if (file_exists(public_path('uploads/pemeriksaan/' . $this->foto_dokumentasi))) {
                return asset('uploads/pemeriksaan/' . $this->foto_dokumentasi);
            }
        }

        return null;
    }
}
