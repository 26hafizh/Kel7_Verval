<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_ruang_operasi', function (Blueprint $table) {
            $table->id('id_operasi');
            $table->string('no_rm', 20)->index(); // Ref Kelompok 8
            $table->unsignedBigInteger('id_rekam_medis')->nullable()->index(); // Ref Kelompok 8
            $table->enum('kode_ruang_ok', ['OK-01', 'OK-02']);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->string('jenis_operasi');
            $table->unsignedBigInteger('dokter_bedah')->index(); // Ref Kelompok 8
            $table->unsignedBigInteger('dokter_anestesi')->index(); // Ref Kelompok 8
            $table->boolean('surgical_safety_verified')->default(false);
            $table->text('laporan_operasi')->nullable();
            $table->enum('status_operasi', [
                'Terjadwal',
                'Berlangsung',
                'Pasca Operasi - RR',
                'Selesai',
            ])->default('Terjadwal');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_ruang_operasi');
    }
};