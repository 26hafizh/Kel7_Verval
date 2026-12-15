<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRawatJalanRequest;
use App\Models\LayananRawatJalan;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RawatJalanController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = LayananRawatJalan::query()->latest();

        if ($request->filled('no_rm')) {
            $query->where('no_rm', $request->no_rm);
        }
        if ($request->filled('id_dokter')) {
            $query->where('id_dokter', $request->id_dokter);
        }
        if ($request->filled('status_pelayanan')) {
            $query->where('status_pelayanan', $request->status_pelayanan);
        }

        return $this->successResponse($query->get(), 'Daftar pelayanan rawat jalan berhasil diambil');
    }

    public function store(StoreRawatJalanRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['status_pelayanan'] = $data['status_pelayanan'] ?? 'Menunggu';

        $rwj = LayananRawatJalan::create($data);

        return $this->successResponse($rwj, 'Data pelayanan rawat jalan berhasil disimpan', 201);
    }

    public function show(int $id): JsonResponse
    {
        $rwj = LayananRawatJalan::findOrFail($id);

        return $this->successResponse($rwj, 'Detail pelayanan rawat jalan berhasil diambil');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'anamnesis_keluhan' => ['sometimes', 'required', 'string'],
            'diagnosis_icd10'   => ['nullable', 'string', 'max:100'],
            'tindakan_medis'    => ['nullable', 'string'],
            'status_pelayanan'  => ['sometimes', 'required', 'in:Menunggu,Diperiksa,Selesai'],
        ]);

        $rwj = LayananRawatJalan::findOrFail($id);
        $rwj->update($validated);

        return $this->successResponse($rwj, 'Data pelayanan rawat jalan berhasil diperbarui');
    }

    public function destroy(int $id): JsonResponse
    {
        $rwj = LayananRawatJalan::findOrFail($id);
        $rwj->delete();

        return $this->successResponse(null, 'Data pelayanan rawat jalan berhasil diarsipkan (soft delete)');
    }
}