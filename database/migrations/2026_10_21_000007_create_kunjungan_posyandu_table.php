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
        Schema::create('kunjungan_posyandu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_posyandu_id')->constrained('jadwal_posyandu')->cascadeOnDelete();
            $table->foreignId('balita_id')->constrained('balita')->cascadeOnDelete();
            $table->foreignId('kader_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('waktu_kehadiran');
            $table->enum('status_kehadiran', ['hadir', 'tidak_hadir', 'izin'])->default('hadir')->index();
            $table->text('keluhan_awal')->nullable();
            $table->timestamps();

            $table->unique(['jadwal_posyandu_id', 'balita_id']);
            $table->index(['balita_id', 'status_kehadiran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan_posyandu');
    }
};
