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
        Schema::create('orang_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('no_kartu_keluarga', 16)->nullable()->index();
            $table->string('nik_ayah', 16)->nullable()->index();
            $table->string('nama_ayah', 100)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->string('nik_ibu', 16)->nullable()->index();
            $table->string('nama_ibu', 100);
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('pendidikan_terakhir_ibu', 50)->nullable();
            $table->string('no_hp', 20)->index();
            $table->text('alamat_domisili');
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orang_tua');
    }
};
