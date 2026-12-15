<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LayananRuangOperasi extends Model
{
    use SoftDeletes;

    protected $table = 'layanan_ruang_operasi';
    protected $primaryKey = 'id_operasi';

    protected $fillable = [
        'no_rm',
        'id_rekam_medis',
        'kode_ruang_ok',
        'waktu_mulai',
        'waktu_selesai',
        'jenis_operasi',
        'dokter_bedah',
        'dokter_anestesi',
        'surgical_safety_verified',
        'laporan_operasi',
        'status_operasi',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'surgical_safety_verified' => 'boolean',
    ];
}