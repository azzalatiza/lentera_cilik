<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class BalitaOrangTua extends Pivot
{
    // Tabel penghubung (pivot) relasi many-to-many antara 'balita' dan 'orang_tua'
    protected $table = 'balita_orang_tua';

    protected $fillable = [
        'balita_id',
        'orang_tua_id',
        'hubungan',
        'is_primary_contact',
    ];

    protected function casts(): array
    {
        return [
            'is_primary_contact' => 'boolean',
        ];
    }
}
