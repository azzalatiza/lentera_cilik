<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KunjunganPosyandu extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'kunjungan_posyandu' di database MySQL (presensi kehadiran balita)
    protected $table = 'kunjungan_posyandu';

    protected $fillable = [
        'jadwal_posyandu_id',
        'balita_id',
        'kader_id',
        'waktu_kehadiran',
        'status_kehadiran',
        'keluhan_awal',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kehadiran' => 'datetime',
        ];
    }

    /**
     * Jadwal kegiatan posyandu.
     */
    public function jadwalPosyandu(): BelongsTo
    {
        return $this->belongsTo(JadwalPosyandu::class, 'jadwal_posyandu_id');
    }

    /**
     * Balita yang hadir.
     */
    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    /**
     * Kader pencatat kehadiran.
     */
    public function kader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_id');
    }

    /**
     * Hasil pemeriksaan antropometri pada kunjungan ini.
     */
    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'kunjungan_posyandu_id');
    }

    /**
     * Catatan imunisasi pada kunjungan ini.
     */
    public function riwayatImunisasi(): HasMany
    {
        return $this->hasMany(RiwayatImunisasi::class, 'kunjungan_posyandu_id');
    }
}
