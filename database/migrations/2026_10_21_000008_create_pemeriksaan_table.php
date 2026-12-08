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
        Schema::create('pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->cascadeOnDelete();
            $table->foreignId('kunjungan_posyandu_id')->nullable()->constrained('kunjungan_posyandu')->nullOnDelete();
            $table->foreignId('kader_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_pemeriksaan')->index();
            $table->unsignedSmallInteger('usia_bulan')->index();
            $table->decimal('berat_badan', 5, 2); // kg, misal: 12.35 kg
            $table->decimal('tinggi_badan', 5, 2); // cm, misal: 88.50 cm
            $table->decimal('lingkar_kepala', 5, 2)->nullable(); // cm
            $table->decimal('lingkar_lengan_atas', 5, 2)->nullable(); // cm (LiLA)
            $table->enum('cara_pengukuran_tinggi', ['terlentang', 'berdiri']);

            // Klasifikasi Status Antropometri Standar Kemenkes RI / WHO
            $table->enum('status_bb_u', [
                'berat_badan_sangat_kurang', 
                'berat_badan_kurang', 
                'berat_badan_normal', 
                'risiko_berat_badan_lebih'
            ])->nullable()->index();

            $table->enum('status_tb_u', [
                'sangat_pendek', 
                'pendek', 
                'normal', 
                'tinggi'
            ])->nullable()->index();

            $table->enum('status_bb_tb', [
                'gizi_buruk', 
                'gizi_kurang', 
                'gizi_baik', 
                'berisiko_gizi_lebih', 
                'gizi_lebih', 
                'obesitas'
            ])->nullable()->index();

            // Z-Score Standard Deviation
            $table->decimal('z_score_bb_u', 5, 2)->nullable();
            $table->decimal('z_score_tb_u', 5, 2)->nullable();
            $table->decimal('z_score_bb_tb', 5, 2)->nullable();

            // Intervensi Kesehatan, Vitamin, dan Suplemen
            $table->enum('pemberian_vitamin_a', ['tidak', 'merah', 'biru'])->default('tidak');
            $table->boolean('pemberian_obat_cacing')->default(false);
            $table->boolean('pemberian_pmt')->default(false); // Pemberian Makanan Tambahan
            $table->boolean('asi_eksklusif')->default(false);
            $table->text('catatan_kader')->nullable();
            $table->timestamps();

            $table->index(['balita_id', 'tanggal_pemeriksaan']);
            $table->index(['balita_id', 'usia_bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan');
    }
};
