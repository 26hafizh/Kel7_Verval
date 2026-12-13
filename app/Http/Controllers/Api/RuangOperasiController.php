<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRuangOperasiRequest;
use App\Models\LayananRuangOperasi;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RuangOperasiController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = LayananRuangOperasi::query()->orderBy('waktu_mulai');

        if ($request->filled('no_rm')) {
            $query->where('no_rm', $request->no_rm);
        }
        if ($request->filled('kode_ruang_ok')) {
            $query->where('kode_ruang_ok', $request->kode_ruang_ok);
        }
        if ($request->filled('status_operasi')) {
            $query->where('status_operasi', $request->status_operasi);
        }

        return $this->successResponse($query->get(), 'Daftar jadwal ruang operasi berhasil diambil');
    }

    public function store(StoreRuangOperasiRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($this->hasScheduleConflict($validated['kode_ruang_ok'], $validated['waktu_mulai'], $validated['waktu_selesai'])) {
            return $this->errorResponse(
                "Jadwal operasi bentrok pada ruang {$validated['kode_ruang_ok']} di rentang waktu tersebut",
                null,
                422
            );
        }

        $validated['surgical_safety_verified'] = $validated['surgical_safety_verified'] ?? false;
        $validated['status_operasi'] = 'Terjadwal';

        $operasi = LayananRuangOperasi::create($validated);

        return $this->successResponse($operasi, 'Jadwal ruang operasi berhasil dibuat', 201);
    }

    public function show(int $id): JsonResponse
    {
        $operasi = LayananRuangOperasi::findOrFail($id);

        return $this->successResponse($operasi, 'Detail jadwal operasi berhasil diambil');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $operasi = LayananRuangOperasi::findOrFail($id);

        $validated = $request->validate([
            'kode_ruang_ok'            => ['sometimes', 'required', 'in:OK-01,OK-02'],
            'waktu_mulai'              => ['sometimes', 'required', 'date'],
            'waktu_selesai'            => ['sometimes', 'required', 'date', 'after:waktu_mulai'],
            'jenis_operasi'            => ['sometimes', 'required', 'string', 'max:255'],
            'dokter_bedah'             => ['sometimes', 'required', 'integer'],
            'dokter_anestesi'          => ['sometimes', 'required', 'integer'],
            'surgical_safety_verified' => ['sometimes', 'boolean'],
            'laporan_operasi'          => ['nullable', 'string'],
        ]);

        $ruang = $validated['kode_ruang_ok'] ?? $operasi->kode_ruang_ok;
        $mulai = $validated['waktu_mulai'] ?? $operasi->waktu_mulai->toDateTimeString();
        $selesai = $validated['waktu_selesai'] ?? $operasi->waktu_selesai->toDateTimeString();

        if ($this->hasScheduleConflict($ruang, $mulai, $selesai, $operasi->id_operasi)) {
            return $this->errorResponse("Jadwal operasi bentrok pada ruang {$ruang} di rentang waktu tersebut", null, 422);
        }

        $operasi->update($validated);

        return $this->successResponse($operasi, 'Data jadwal operasi berhasil diperbarui');
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $operasi = LayananRuangOperasi::findOrFail($id);

        $validated = $request->validate([
            'status_operasi'           => ['required', 'in:Terjadwal,Berlangsung,Pasca Operasi - RR,Selesai'],
            'surgical_safety_verified' => ['nullable', 'boolean'],
            'laporan_operasi'          => ['nullable', 'string'],
        ]);

        $isVerified = array_key_exists('surgical_safety_verified', $validated)
            ? (bool) $validated['surgical_safety_verified']
            : $operasi->surgical_safety_verified;

        if ($validated['status_operasi'] === 'Berlangsung' && !$isVerified) {
            return $this->errorResponse(
                'Surgical Safety Checklist wajib diverifikasi sebelum status operasi diubah menjadi Berlangsung',
                null,
                422
            );
        }

        $operasi->update([
            'status_operasi'           => $validated['status_operasi'],
            'surgical_safety_verified' => $isVerified,
            'laporan_operasi'          => $validated['laporan_operasi'] ?? $operasi->laporan_operasi,
        ]);

        return $this->successResponse($operasi, 'Status operasi berhasil diperbarui');
    }

    public function destroy(int $id): JsonResponse
    {
        $operasi = LayananRuangOperasi::findOrFail($id);
        $operasi->delete();

        return $this->successResponse(null, 'Data ruang operasi berhasil diarsipkan (soft delete)');
    }

    private function hasScheduleConflict(string $kodeRuangOk, string $waktuMulai, string $waktuSelesai, ?int $ignoreId = null): bool
    {
        return LayananRuangOperasi::where('kode_ruang_ok', $kodeRuangOk)
            ->whereIn('status_operasi', ['Terjadwal', 'Berlangsung'])
            ->when($ignoreId, fn ($q) => $q->where('id_operasi', '!=', $ignoreId))
            ->where('waktu_mulai', '<', $waktuSelesai)
            ->where('waktu_selesai', '>', $waktuMulai)
            ->exists();
    }
}