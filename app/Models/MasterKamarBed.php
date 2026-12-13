<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKamarBed extends Model
{
    use SoftDeletes;

    protected $table = 'master_kamar_bed';
    protected $primaryKey = 'id_bed';

    protected $fillable = [
        'kode_bed',
        'nama_ruangan',
        'kelas_perawatan',
        'status_bed',
    ];

    public function rawatInap(): HasMany
    {
        return $this->hasMany(LayananRawatInap::class, 'id_bed', 'id_bed');
    }
}