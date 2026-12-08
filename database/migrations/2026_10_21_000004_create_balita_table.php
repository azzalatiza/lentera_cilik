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
        Schema::create('balita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained('posyandu')->restrictOnDelete();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('no_kartu_keluarga', 16)->nullable()->index();
            $table->string('nama_lengkap', 120)->index();
            $table->string('nama_panggilan', 50)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir')->index();
            $table->unsignedTinyInteger('anak_ke')->default(1);
            $table->decimal('berat_badan_lahir', 5, 2); // kg
            $table->decimal('panjang_badan_lahir', 5, 2); // cm
            $table->decimal('lingkar_kepala_lahir', 5, 2)->nullable(); // cm
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', 'Tidak Tahu'])->default('Tidak Tahu');
            $table->boolean('memiliki_buku_kia')->default(true);
            $table->boolean('status_aktif')->default(true)->index();
            $table->text('catatan_khusus')->nullable();
            $table->timestamps();

            $table->index(['posyandu_id', 'status_aktif']);
            $table->index(['nama_lengkap', 'tanggal_lahir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balita');
    }
};
