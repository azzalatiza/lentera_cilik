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
        Schema::create('riwayat_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->cascadeOnDelete();
            $table->foreignId('jenis_imunisasi_id')->constrained('jenis_imunisasi')->restrictOnDelete();
            $table->foreignId('kunjungan_posyandu_id')->nullable()->constrained('kunjungan_posyandu')->nullOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_imunisasi')->index();
            $table->unsignedSmallInteger('usia_saat_vaksin_bulan');
            $table->string('nomor_batch_vaksin', 50)->nullable();
            $table->enum('status', ['diberikan', 'ditunda', 'tidak_diberikan'])->default('diberikan')->index();
            $table->text('catatan_kipi')->nullable();
            $table->timestamps();

            $table->index(['balita_id', 'jenis_imunisasi_id']);
            $table->index(['balita_id', 'tanggal_imunisasi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_imunisasi');
    }
};
