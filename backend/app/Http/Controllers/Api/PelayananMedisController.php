<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LayananIgdTriage;
use App\Models\LayananRawatInap;
use App\Models\LayananRawatJalan;
use App\Models\LayananRuangOperasi;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PelayananMedisController extends Controller
{
    use ApiResponse;

    public function riwayatByNoRm(string $noRm): JsonResponse
    {
        $data = [
            'no_rm'         => $noRm,
            'igd'           => LayananIgdTriage::where('no_rm', $noRm)->latest('waktu_masuk')->get(),
            'rawat_jalan'   => LayananRawatJalan::where('no_rm', $noRm)->latest()->get(),
            'rawat_inap'    => LayananRawatInap::with(['kamarBed', 'cppt'])->where('no_rm', $noRm)->latest('waktu_masuk')->get(),
            'ruang_operasi' => LayananRuangOperasi::where('no_rm', $noRm)->latest('waktu_mulai')->get(),
        ];

        return $this->successResponse($data, "Riwayat pelayanan medis untuk No. RM {$noRm} berhasil diambil");
    }
}