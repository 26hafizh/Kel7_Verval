<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_kamar_bed', function (Blueprint $table) {
            $table->id('id_bed');
            $table->string('kode_bed', 20)->unique(); // Contoh: VIP-01, K1-01
            $table->string('nama_ruangan', 100);
            $table->enum('kelas_perawatan', ['VVIP', 'Kelas 1', 'Kelas 2', 'Kelas 3', 'Isolasi']);
            $table->enum('status_bed', ['Kosong', 'Terisi', 'Dibersihkan', 'Pemeliharaan'])->default('Kosong');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_kamar_bed');
    }
};