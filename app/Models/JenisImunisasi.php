<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisImunisasi extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'jenis_imunisasi' di database MySQL (master data vaksin)
    protected $table = 'jenis_imunisasi';

    protected $fillable = [
        'kode_vaksin',
        'nama_vaksin',
        'usia_wajib_bulan',
        'rentang_maksimal_bulan',
        'deskripsi',
        'is_mandatory',
    ];

    protected function casts(): array
    {
        return [
            'usia_wajib_bulan' => 'integer',
            'rentang_maksimal_bulan' => 'integer',
            'is_mandatory' => 'boolean',
        ];
    }

    /**
     * Catatan pemberian untuk jenis imunisasi ini.
     */
    public function riwayatImunisasi(): HasMany
    {
        return $this->hasMany(RiwayatImunisasi::class, 'jenis_imunisasi_id');
    }
}
