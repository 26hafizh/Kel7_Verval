<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LayananRawatInap extends Model
{
    use SoftDeletes;

    protected $table = 'layanan_rawat_inap';
    protected $primaryKey = 'id_rwi';

    protected $fillable = [
        'no_rm',
        'id_bed',
        'id_rekam_medis',
        'waktu_masuk',
        'waktu_keluar',
        'dpjp_dokter',
        'status_inap',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    public function kamarBed(): BelongsTo
    {
        return $this->belongsTo(MasterKamarBed::class, 'id_bed', 'id_bed');
    }

    public function cppt(): HasMany
    {
        return $this->hasMany(CpptRwi::class, 'id_rwi', 'id_rwi')->orderByDesc('waktu_catat');
    }
}