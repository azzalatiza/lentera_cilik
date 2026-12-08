<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kader extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'kader' di database MySQL (profil lengkap kader posyandu)
    protected $table = 'kader';

    protected $fillable = [
        'user_id',
        'posyandu_id',
        'nik',
        'nama_lengkap',
        'jabatan',
        'no_sk_tugas',
        'tanggal_mulai_tugas',
        'no_hp',
        'alamat',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai_tugas' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Akun kredensial login pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Posyandu tempat kader ditugaskan.
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * Catatan pemeriksaan yang dilakukan oleh kader ini.
     */
    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'kader_id', 'user_id');
    }

    /**
     * Catatan imunisasi yang disuntikkan/diberikan oleh kader ini.
     */
    public function riwayatImunisasi(): HasMany
    {
        return $this->hasMany(RiwayatImunisasi::class, 'petugas_id', 'user_id');
    }
}

