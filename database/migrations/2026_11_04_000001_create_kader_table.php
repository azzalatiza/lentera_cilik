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
        Schema::create('kader', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->unique();
            $table->foreignId('posyandu_id')->nullable()->constrained('posyandu')->nullOnDelete();
            $table->string('nik', 16)->nullable()->index();
            $table->string('nama_lengkap', 100);
            $table->string('jabatan', 50)->default('Kader Posyandu');
            $table->string('no_sk_tugas', 50)->nullable();
            $table->date('tanggal_mulai_tugas')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->boolean('status_aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kader');
    }
};

