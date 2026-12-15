<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LayananIgdTriage extends Model
{
    use SoftDeletes;

    protected $table = 'layanan_igd_triage';
    protected $primaryKey = 'id_igd';

    protected $fillable = [
        'id_kunjungan_antrian',
        'no_rm',
        'id_rekam_medis',
        'waktu_masuk',
        'tekanan_darah',
        'frekuensi_nadi',
        'suhu_tubuh',
        'spo2',
        'skor_gcs',
        'kategori_triase',
        'keluhan_utama',
        'tindakan_awal',
        'status_lanjut',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'frekuensi_nadi' => 'integer',
        'suhu_tubuh' => 'decimal:1',
        'spo2' => 'integer',
        'skor_gcs' => 'integer',
    ];

    protected $appends = ['is_kritis'];

    public function getIsKritisAttribute(): bool
    {
        return $this->spo2 < 90 || $this->skor_gcs <= 8;
    }
}