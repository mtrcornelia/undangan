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
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tema')->constrained('temas')->onDelete('cascade');
            $table->string('nama_suami');
            $table->string('ayah_suami')->nullable();
            $table->string('ibu_suami')->nullable();
            $table->string('nama_istri');
            $table->string('ayah_istri')->nullable();
            $table->string('ibu_istri')->nullable();
            $table->string('tempat_akad')->nullable();
            $table->date('tanggal_akad')->nullable();
            $table->time('waktu_akad')->nullable();
            $table->string('tempat_resepsi')->nullable();
            $table->date('tanggal_resepsi')->nullable();
            $table->time('waktu_resepsi')->nullable();
            $table->string('maps_link')->nullable();
            $table->string('foto_utama')->nullable();
            $table->string('foto_istri')->nullable();
            $table->string('foto_suami')->nullable();
            $table->string('lagu')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galerys');
    }
};
