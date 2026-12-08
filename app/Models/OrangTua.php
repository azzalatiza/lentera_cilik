<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OrangTua extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'orang_tua' di database MySQL
    protected $table = 'orang_tua';

    protected $fillable = [
        'user_id',
        'no_kartu_keluarga',
        'nik_ayah',
        'nama_ayah',
        'pekerjaan_ayah',
        'nik_ibu',
        'nama_ibu',
        'pekerjaan_ibu',
        'pendidikan_terakhir_ibu',
        'no_hp',
        'alamat_domisili',
        'rt',
        'rw',
    ];

    /**
     * Akun user jika orang tua telah terdaftar di sistem.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Balita yang terhubung dengan orang tua ini.
     */
    public function balita(): BelongsToMany
    {
        return $this->belongsToMany(Balita::class, 'balita_orang_tua', 'orang_tua_id', 'balita_id')
            ->withPivot('hubungan', 'is_primary_contact')
            ->withTimestamps();
    }
}
