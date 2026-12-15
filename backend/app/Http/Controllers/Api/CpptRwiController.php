<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCpptRwiRequest;
use App\Models\CpptRwi;
use App\Models\LayananRawatInap;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class CpptRwiController extends Controller
{
    use ApiResponse;

    public function index(int $id): JsonResponse
    {
        $rwi = LayananRawatInap::findOrFail($id);

        return $this->successResponse($rwi->cppt, 'Daftar catatan CPPT pasien berhasil diambil');
    }

    public function store(StoreCpptRwiRequest $request, int $id): JsonResponse
    {
        $rwi = LayananRawatInap::findOrFail($id);

        if ($rwi->status_inap === 'Selesai / Pulang') {
            return $this->errorResponse('Tidak dapat menambahkan CPPT karena pasien sudah pulang', null, 422);
        }

        $data = $request->validated();
        $data['id_rwi'] = $rwi->id_rwi;

        $cppt = CpptRwi::create($data);

        return $this->successResponse($cppt, 'Catatan CPPT (SOAP) berhasil ditambahkan', 201);
    }
}