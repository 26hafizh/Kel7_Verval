<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cppt_rwi', function (Blueprint $table) {
            $table->id('id_cppt');
            $table->unsignedBigInteger('id_rwi');
            $table->dateTime('waktu_catat');
            $table->unsignedBigInteger('id_pegawai')->index(); // Ref petugas pencatat
            $table->text('soap_subjective');
            $table->text('soap_objective');
            $table->text('soap_assessment');
            $table->text('soap_plan');
            $table->text('instruksi_medis')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_rwi')
                ->references('id_rwi')
                ->on('layanan_rawat_inap')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cppt_rwi');
    }
};