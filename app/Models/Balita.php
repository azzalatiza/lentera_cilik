<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Balita extends Model
{
    use HasFactory;

    // Model ini terhubung ke tabel 'balita' di database MySQL
    protected $table = 'balita';

    // Daftar kolom tabel 'balita' yang boleh diisi langsung saat simpan/update
    protected $fillable = [
        'posyandu_id',
        'nik',
        'no_kartu_keluarga',
        'nama_lengkap',
        'nama_panggilan',
        'foto_profil',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'anak_ke',
        'berat_badan_lahir',
        'panjang_badan_lahir',
        'lingkar_kepala_lahir',
        'golongan_darah',
        'memiliki_buku_kia',
        'status_aktif',
        'catatan_khusus',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'berat_badan_lahir' => 'decimal:2',
            'panjang_badan_lahir' => 'decimal:2',
            'lingkar_kepala_lahir' => 'decimal:2',
            'memiliki_buku_kia' => 'boolean',
            'status_aktif' => 'boolean',
            'anak_ke' => 'integer',
        ];
    }

    /**
     * Hitung usia dalam bulan penuh saat ini.
     */
    public function getUsiaBulanAttribute(): int
    {
        if (!$this->tanggal_lahir) {
            return 0;
        }

        return (int) Carbon::parse($this->tanggal_lahir)->diffInMonths(Carbon::now());
    }

    /**
     * Format usia yang manusiawi (misal: "1 tahun 3 bulan" atau "8 bulan").
     */
    public function getUsiaFormattedAttribute(): string
    {
        if (!$this->tanggal_lahir) {
            return '-';
        }

        $lahir = Carbon::parse($this->tanggal_lahir);
        $diff = $lahir->diff(Carbon::now());

        if ($diff->y > 0) {
            return "{$diff->y} tahun {$diff->m} bulan";
        }

        if ($diff->m > 0) {
            return "{$diff->m} bulan {$diff->d} hari";
        }

        return "{$diff->d} hari";
    }

    /**
     * Label jenis kelamin ramah pembaca.
     */
    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * URL Foto profil balita (fallback ke null jika belum ada).
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_profil && file_exists(public_path('uploads/balita/' . $this->foto_profil))) {
            return asset('uploads/balita/' . $this->foto_profil);
        }

        return null;
    }

    /**
     * Posyandu tempat balita terdaftar.
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * Orang tua / wali balita.
     */
    public function orangTua(): BelongsToMany
    {
        return $this->belongsToMany(OrangTua::class, 'balita_orang_tua', 'balita_id', 'orang_tua_id')
            ->withPivot('hubungan', 'is_primary_contact')
            ->withTimestamps();
    }

    /**
     * Riwayat pemeriksaan antropometri balita.
     */
    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'balita_id')->orderBy('tanggal_pemeriksaan', 'asc');
    }

    /**
     * Riwayat imunisasi balita.
     */
    public function riwayatImunisasi(): HasMany
    {
        return $this->hasMany(RiwayatImunisasi::class, 'balita_id')->orderBy('tanggal_imunisasi', 'asc');
    }

    /**
     * Riwayat kehadiran posyandu.
     */
    public function kunjunganPosyandu(): HasMany
    {
        return $this->hasMany(KunjunganPosyandu::class, 'balita_id')->orderBy('waktu_kehadiran', 'desc');
    }

    /**
     * Data pemeriksaan pertumbuhan paling terkini.
     */
    public function pemeriksaanTerakhir(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'balita_id')->latestOfMany('tanggal_pemeriksaan');
    }
}
