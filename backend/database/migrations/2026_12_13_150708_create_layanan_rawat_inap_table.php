<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_rawat_inap', function (Blueprint $table) {
            $table->id('id_rwi');
            $table->string('no_rm', 20)->index(); // Ref Kelompok 8
            $table->unsignedBigInteger('id_bed');
            $table->unsignedBigInteger('id_rekam_medis')->nullable()->index(); // Ref Kelompok 8
            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_keluar')->nullable();
            $table->unsignedBigInteger('dpjp_dokter')->index(); // Ref Kelompok 8
            $table->enum('status_inap', [
                'Dirawat',
                'Rencana Pulang',
                'Selesai / Pulang',
            ])->default('Dirawat');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_bed')
                ->references('id_bed')
                ->on('master_kamar_bed')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_rawat_inap');
    }
};