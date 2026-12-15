<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LayananRawatJalan extends Model
{
    use SoftDeletes;

    protected $table = 'layanan_rawat_jalan';
    protected $primaryKey = 'id_rwj';

    protected $fillable = [
        'id_kunjungan_antrian',
        'no_rm',
        'id_dokter',
        'id_rekam_medis',
        'nama_poliklinik',
        'anamnesis_keluhan',
        'diagnosis_icd10',
        'tindakan_medis',
        'status_pelayanan',
    ];
}