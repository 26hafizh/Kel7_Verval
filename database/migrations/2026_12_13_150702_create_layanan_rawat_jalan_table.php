<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_rawat_jalan', function (Blueprint $table) {
            $table->id('id_rwj');
            $table->unsignedBigInteger('id_kunjungan_antrian')->nullable()->index(); // Ref Kelompok 5
            $table->string('no_rm', 20)->index(); // Ref Kelompok 8
            $table->unsignedBigInteger('id_dokter')->index(); // Ref Kelompok 8
            $table->unsignedBigInteger('id_rekam_medis')->nullable()->index(); // Ref Kelompok 8
            $table->string('nama_poliklinik', 100);
            $table->text('anamnesis_keluhan');
            $table->string('diagnosis_icd10', 100)->nullable();
            $table->text('tindakan_medis')->nullable();
            $table->enum('status_pelayanan', [
                'Menunggu',
                'Diperiksa',
                'Selesai',
            ])->default('Menunggu');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_rawat_jalan');
    }
};