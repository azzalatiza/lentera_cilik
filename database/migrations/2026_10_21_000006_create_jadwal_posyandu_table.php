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
        Schema::create('jadwal_posyandu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained('posyandu')->cascadeOnDelete();
            $table->date('tanggal_pelaksanaan')->index();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('tema_kegiatan', 150);
            $table->string('lokasi', 200)->nullable();
            $table->enum('status', ['terjadwal', 'berlangsung', 'selesai', 'dibatalkan'])->default('terjadwal')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['posyandu_id', 'tanggal_pelaksanaan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_posyandu');
    }
};
