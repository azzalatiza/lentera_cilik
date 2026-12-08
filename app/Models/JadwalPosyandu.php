<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPosyandu extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'jadwal_posyandu' di database MySQL
    protected $table = 'jadwal_posyandu';

    protected $fillable = [
        'posyandu_id',
        'tanggal_pelaksanaan',
        'jam_mulai',
        'jam_selesai',
        'tema_kegiatan',
        'lokasi',
        'status',
        'keterangan',
        'foto_kegiatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'date',
        ];
    }

    /**
     * Posyandu penyelenggara.
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * Catatan presensi kunjungan untuk jadwal ini.
     */
    public function kunjunganPosyandu(): HasMany
    {
        return $this->hasMany(KunjunganPosyandu::class, 'jadwal_posyandu_id');
    }

    /**
     * URL Foto dokumentasi kegiatan posyandu.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_kegiatan && file_exists(public_path('uploads/jadwal/' . $this->foto_kegiatan))) {
            return asset('uploads/jadwal/' . $this->foto_kegiatan);
        }

        return null;
    }

    /**
     * Cek apakah jadwal sudah lewat hari ini.
     */
    public function getIsPastAttribute(): bool
    {
        return $this->tanggal_pelaksanaan->isPast() && !$this->tanggal_pelaksanaan->isToday();
    }

    /**
     * Status efektif jadwal posyandu (otomatis 'selesai' jika tanggal telah lewat).
     */
    public function getStatusEfektifAttribute(): string
    {
        if ($this->status === 'dibatalkan') {
            return 'dibatalkan';
        }
        if ($this->is_past || $this->status === 'selesai') {
            return 'selesai';
        }
        return 'terjadwal';
    }
}
