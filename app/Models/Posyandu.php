<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posyandu extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'posyandu' di database MySQL
    protected $table = 'posyandu';

    protected $fillable = [
        'nama_posyandu',
        'alamat',
        'rt',
        'rw',
        'kelurahan_desa',
        'kecamatan',
        'kota_kabupaten',
        'nama_penanggung_jawab',
        'no_telepon',
    ];

    /**
     * Balita binaan di posyandu ini.
     */
    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class, 'posyandu_id');
    }

    /**
     * Jadwal pelaksanaan di posyandu ini.
     */
    public function jadwalPosyandu(): HasMany
    {
        return $this->hasMany(JadwalPosyandu::class, 'posyandu_id');
    }

    /**
     * Daftar Kader posyandu yang bertugas di posyandu ini.
     * Daftar Akun Pengguna Kader yang bertugas di posyandu ini.
     */
    public function kader(): HasMany
    {
        return $this->hasMany(User::class, 'posyandu_id')->where('role', 'kader');
    }

    /**
     * Daftar Profil Kader terdaftar di posyandu ini.
     */
    public function kaderProfiles(): HasMany
    {
        return $this->hasMany(Kader::class, 'posyandu_id');
    }
}
