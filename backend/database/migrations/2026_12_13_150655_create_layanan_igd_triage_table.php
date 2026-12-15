<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_igd_triage', function (Blueprint $table) {
            $table->id('id_igd');
            $table->unsignedBigInteger('id_kunjungan_antrian')->nullable()->index(); // Ref Kelompok 5
            $table->string('no_rm', 20)->index(); // Ref Kelompok 8
            $table->unsignedBigInteger('id_rekam_medis')->nullable()->index(); // Ref Kelompok 8
            $table->dateTime('waktu_masuk');
            $table->string('tekanan_darah', 20);
            $table->integer('frekuensi_nadi');
            $table->decimal('suhu_tubuh', 4, 1);
            $table->integer('spo2');
            $table->integer('skor_gcs');
            $table->enum('kategori_triase', [
                'Merah - Resusitasi',
                'Kuning - Urgen',
                'Hijau - Non-Urgen',
                'Hitam - Meninggal',
            ]);
            $table->text('keluhan_utama');
            $table->text('tindakan_awal')->nullable();
            $table->enum('status_lanjut', [
                'Ditangani IGD',
                'Rawat Jalan',
                'Transfer Rawat Inap',
                'Rujuk Ruang Operasi',
                'Pulang',
            ])->default('Ditangani IGD');
            $table->timestamps();
            $table->softDeletes();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE layanan_igd_triage ADD CONSTRAINT chk_igd_spo2 CHECK (spo2 BETWEEN 0 AND 100)');
            DB::statement('ALTER TABLE layanan_igd_triage ADD CONSTRAINT chk_igd_gcs CHECK (skor_gcs BETWEEN 3 AND 15)');
            DB::statement('ALTER TABLE layanan_igd_triage ADD CONSTRAINT chk_igd_nadi CHECK (frekuensi_nadi > 0)');
            DB::statement('ALTER TABLE layanan_igd_triage ADD CONSTRAINT chk_igd_suhu CHECK (suhu_tubuh > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_igd_triage');
    }
};