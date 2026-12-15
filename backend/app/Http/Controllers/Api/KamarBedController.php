<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterKamarBed;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KamarBedController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = MasterKamarBed::query()->orderBy('kode_bed');

        if ($request->filled('status')) {
            $query->where('status_bed', $request->status);
        }
        if ($request->filled('kelas')) {
            $query->where('kelas_perawatan', $request->kelas);
        }

        return $this->successResponse($query->get(), 'Daftar master kamar dan bed berhasil diambil');
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status_bed' => ['required', 'in:Kosong,Terisi,Dibersihkan,Pemeliharaan'],
        ]);

        $bed = MasterKamarBed::findOrFail($id);

        $hasActivePatient = $bed->rawatInap()
            ->whereIn('status_inap', ['Dirawat', 'Rencana Pulang'])
            ->exists();

        if ($hasActivePatient && $validated['status_bed'] !== 'Terisi') {
            return $this->errorResponse(
                "Status bed {$bed->kode_bed} tidak dapat diubah karena masih ditempati pasien aktif",
                null,
                422
            );
        }

        $bed->update(['status_bed' => $validated['status_bed']]);

        return $this->successResponse($bed, 'Status kamar/bed berhasil diperbarui');
    }
}