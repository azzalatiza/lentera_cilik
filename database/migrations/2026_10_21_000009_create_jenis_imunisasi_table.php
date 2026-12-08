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
        Schema::create('jenis_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_vaksin', 30)->unique();
            $table->string('nama_vaksin', 100);
            $table->unsignedSmallInteger('usia_wajib_bulan')->index();
            $table->unsignedSmallInteger('rentang_maksimal_bulan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_imunisasi');
    }
};
