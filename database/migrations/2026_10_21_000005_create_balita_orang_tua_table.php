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
        Schema::create('balita_orang_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->cascadeOnDelete();
            $table->foreignId('orang_tua_id')->constrained('orang_tua')->cascadeOnDelete();
            $table->enum('hubungan', ['ibu_kandung', 'ayah_kandung', 'wali'])->default('ibu_kandung');
            $table->boolean('is_primary_contact')->default(true);
            $table->timestamps();

            $table->unique(['balita_id', 'orang_tua_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balita_orang_tua');
    }
};
