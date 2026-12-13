<?php

use App\Http\Controllers\Api\CpptRwiController;
use App\Http\Controllers\Api\IgdTriageController;
use App\Http\Controllers\Api\KamarBedController;
use App\Http\Controllers\Api\PelayananMedisController;
use App\Http\Controllers\Api\RawatInapController;
use App\Http\Controllers\Api\RawatJalanController;
use App\Http\Controllers\Api\RuangOperasiController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $dbStatus = 'connected';
    } catch (\Throwable $e) {
        $dbStatus = 'disconnected: ' . $e->getMessage();
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Service Modul Pelayanan Medis (Kelompok 7) aktif',
        'data' => [
            'service' => 'salinacare-pelayanan-medis',
            'timezone' => config('app.timezone'),
            'database' => $dbStatus,
        ],
    ]);
});

// Sub-Modul IGD & Triase
Route::apiResource('igd', IgdTriageController::class)->except(['update']);
Route::patch('igd/{id}/disposisi', [IgdTriageController::class, 'updateDisposisi']);

// Sub-Modul Rawat Jalan
Route::apiResource('rawat-jalan', RawatJalanController::class);

// Sub-Modul Master Kamar/Bed & Rawat Inap + CPPT
Route::get('kamar-bed', [KamarBedController::class, 'index']);
Route::patch('kamar-bed/{id}/status', [KamarBedController::class, 'updateStatus']);

Route::get('rawat-inap', [RawatInapController::class, 'index']);
Route::get('rawat-inap/{id}', [RawatInapController::class, 'show']);
Route::post('rawat-inap/admisi', [RawatInapController::class, 'admisi']);
Route::patch('rawat-inap/{id}/pulang', [RawatInapController::class, 'pulang']);
Route::delete('rawat-inap/{id}', [RawatInapController::class, 'destroy']);

Route::get('rawat-inap/{id}/cppt', [CpptRwiController::class, 'index']);
Route::post('rawat-inap/{id}/cppt', [CpptRwiController::class, 'store']);

// Sub-Modul Ruang Operasi (OK)
Route::apiResource('operasi', RuangOperasiController::class);
Route::patch('operasi/{id}/status', [RuangOperasiController::class, 'updateStatus']);

// Endpoint Integrasi Lintas Modul (Kelompok 8 - Rekam Medis)
Route::get('pelayanan-medis/riwayat/{no_rm}', [PelayananMedisController::class, 'riwayatByNoRm']);