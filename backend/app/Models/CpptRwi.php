<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpptRwi extends Model
{
    use SoftDeletes;

    protected $table = 'cppt_rwi';
    protected $primaryKey = 'id_cppt';

    protected $fillable = [
        'id_rwi',
        'waktu_catat',
        'id_pegawai',
        'soap_subjective',
        'soap_objective',
        'soap_assessment',
        'soap_plan',
        'instruksi_medis',
    ];

    protected $casts = [
        'waktu_catat' => 'datetime',
    ];

    public function rawatInap(): BelongsTo
    {
        return $this->belongsTo(LayananRawatInap::class, 'id_rwi', 'id_rwi');
    }
}