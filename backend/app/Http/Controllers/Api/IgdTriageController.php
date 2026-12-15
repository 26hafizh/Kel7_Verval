<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIgdTriageRequest;
use App\Models\LayananIgdTriage;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IgdTriageController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = LayananIgdTriage::query()->latest('waktu_masuk');

        if ($request->filled('no_rm')) {
            $query->where('no_rm', $request->no_rm);
        }
        if ($request->filled('kategori_triase')) {
            $query->where('kategori_triase', $request->kategori_triase);
        }
        if ($request->filled('status_lanjut')) {
            $query->where('status_lanjut', $request->status_lanjut);
        }

        return $this->successResponse($query->get(), 'Daftar pelayanan IGD berhasil diambil');
    }

    public function store(StoreIgdTriageRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['status_lanjut'] = $data['status_lanjut'] ?? 'Ditangani IGD';

        $igd = LayananIgdTriage::create($data);

        $message = $igd->is_kritis
            ? 'Data triase IGD tersimpan. PERINGATAN DINI: Pasien dalam kondisi kritis (SpO2 < 90% atau GCS <= 8)'
            : 'Data triase IGD berhasil disimpan';

        return $this->successResponse($igd, $message, 201);
    }

    public function show(int $id): JsonResponse
    {
        $igd = LayananIgdTriage::findOrFail($id);

        return $this->successResponse($igd, 'Detail pelayanan IGD berhasil diambil');
    }

    public function updateDisposisi(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status_lanjut' => ['required', 'in:Ditangani IGD,Rawat Jalan,Transfer Rawat Inap,Rujuk Ruang Operasi,Pulang'],
            'tindakan_awal' => ['nullable', 'string'],
        ]);

        $igd = LayananIgdTriage::findOrFail($id);
        $igd->update($validated);

        return $this->successResponse($igd, 'Status disposisi IGD berhasil diperbarui');
    }

    public function destroy(int $id): JsonResponse
    {
        $igd = LayananIgdTriage::findOrFail($id);
        $igd->delete();

        return $this->successResponse(null, 'Data pelayanan IGD berhasil diarsipkan (soft delete)');
    }
}