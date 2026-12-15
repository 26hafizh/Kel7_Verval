<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdmisiRawatInapRequest;
use App\Models\LayananRawatInap;
use App\Models\MasterKamarBed;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RawatInapController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = LayananRawatInap::with('kamarBed')->latest('waktu_masuk');

        if ($request->filled('no_rm')) {
            $query->where('no_rm', $request->no_rm);
        }
        if ($request->filled('status_inap')) {
            $query->where('status_inap', $request->status_inap);
        }

        return $this->successResponse($query->get(), 'Daftar pelayanan rawat inap berhasil diambil');
    }

    public function show(int $id): JsonResponse
    {
        $rwi = LayananRawatInap::with(['kamarBed', 'cppt'])->findOrFail($id);

        return $this->successResponse($rwi, 'Detail rawat inap beserta CPPT berhasil diambil');
    }

    public function admisi(AdmisiRawatInapRequest $request): JsonResponse
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($validated) {
            $bed = MasterKamarBed::where('id_bed', $validated['id_bed'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($bed->status_bed !== 'Kosong') {
                return $this->errorResponse(
                    "Bed {$bed->kode_bed} tidak tersedia (status saat ini: {$bed->status_bed})",
                    null,
                    409
                );
            }

            $rwi = LayananRawatInap::create([
                'no_rm'          => $validated['no_rm'],
                'id_bed'         => $bed->id_bed,
                'id_rekam_medis' => $validated['id_rekam_medis'] ?? null,
                'waktu_masuk'    => $validated['waktu_masuk'],
                'dpjp_dokter'    => $validated['dpjp_dokter'],
                'status_inap'    => 'Dirawat',
            ]);

            $bed->update(['status_bed' => 'Terisi']);

            return $this->successResponse(
                $rwi->load('kamarBed'),
                'Admisi rawat inap berhasil dan status bed diperbarui menjadi Terisi',
                201
            );
        });
    }

    public function pulang(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'waktu_keluar' => ['nullable', 'date'],
        ]);

        return DB::transaction(function () use ($validated, $id) {
            $rwi = LayananRawatInap::lockForUpdate()->findOrFail($id);

            if ($rwi->status_inap === 'Selesai / Pulang') {
                return $this->errorResponse('Pasien pada sesi rawat inap ini sudah dipulangkan', null, 422);
            }

            $rwi->update([
                'waktu_keluar' => $validated['waktu_keluar'] ?? now(),
                'status_inap'  => 'Selesai / Pulang',
            ]);

            $rwi->kamarBed()->update(['status_bed' => 'Dibersihkan']);

            return $this->successResponse(
                $rwi->load('kamarBed'),
                'Pasien berhasil dipulangkan dan status bed berubah menjadi Dibersihkan'
            );
        });
    }

    public function destroy(int $id): JsonResponse
    {
        $rwi = LayananRawatInap::findOrFail($id);

        if ($rwi->status_inap !== 'Selesai / Pulang') {
            return $this->errorResponse('Sesi rawat inap yang masih aktif tidak dapat diarsipkan sebelum dipulangkan', null, 422);
        }

        $rwi->delete();

        return $this->successResponse(null, 'Data rawat inap berhasil diarsipkan (soft delete)');
    }
}