<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah foto_profil pada tabel balita
        Schema::table('balita', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('nama_panggilan');
        });

        // 2. Tambah foto_dokumentasi pada tabel pemeriksaan (bukti timbang/antropometri)
        Schema::table('pemeriksaan', function (Blueprint $table) {
            $table->string('foto_dokumentasi')->nullable()->after('catatan_kader');
        });

        // 3. Tambah foto_dokumentasi pada tabel riwayat_imunisasi (bukti penyuntikan/vaksin)
        Schema::table('riwayat_imunisasi', function (Blueprint $table) {
            $table->string('foto_dokumentasi')->nullable()->after('catatan_kipi');
        });

        // 4. Tambah foto_kegiatan pada tabel jadwal_posyandu (dokumentasi sesi posyandu)
        Schema::table('jadwal_posyandu', function (Blueprint $table) {
            $table->string('foto_kegiatan')->nullable()->after('keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('balita', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });

        Schema::table('pemeriksaan', function (Blueprint $table) {
            $table->dropColumn('foto_dokumentasi');
        });

        Schema::table('riwayat_imunisasi', function (Blueprint $table) {
            $table->dropColumn('foto_dokumentasi');
        });

        Schema::table('jadwal_posyandu', function (Blueprint $table) {
            $table->dropColumn('foto_kegiatan');
        });
    }
};

