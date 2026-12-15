<?php

namespace Tests\Feature;

use App\Models\LayananIgdTriage;
use App\Models\LayananRawatInap;
use App\Models\LayananRawatJalan;
use App\Models\LayananRuangOperasi;
use App\Models\MasterKamarBed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelayananMedisVervalTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // 1. PENGUJIAN SUB-MODUL IGD & TRIASE (FR-PM-04)
    // =========================================================================

    public function test_igd_menyimpan_triase_dan_memicu_early_warning_saat_kritis(): void
    {
        $payload = [
            'id_kunjungan_antrian' => 101,
            'no_rm'                => 'RM-2026-0001',
            'waktu_masuk'          => '2026-12-13 08:30:00',
            'tekanan_darah'        => '90/60',
            'frekuensi_nadi'       => 125,
            'suhu_tubuh'           => 38.5,
            'spo2'                 => 87, // Kritis (< 90)
            'skor_gcs'             => 8,  // Kritis (<= 8)
            'kategori_triase'      => 'Merah - Resusitasi',
            'keluhan_utama'        => 'Sesak napas berat dan penurunan kesadaran',
            'tindakan_awal'        => 'Pemasangan oksigen NRM 15 Lpm',
        ];

        $response = $this->postJson('/api/igd', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.is_kritis', true)
            ->assertJsonPath('data.status_lanjut', 'Ditangani IGD');

        $this->assertDatabaseHas('layanan_igd_triage', [
            'no_rm'           => 'RM-2026-0001',
            'kategori_triase' => 'Merah - Resusitasi',
        ]);
    }

    public function test_igd_menolak_nilai_batas_gcs_dan_spo2_tidak_valid(): void
    {
        $payloadInvalid = [
            'no_rm'           => 'RM-2026-0002',
            'waktu_masuk'     => '2026-12-13 09:00:00',
            'tekanan_darah'   => '120/80',
            'frekuensi_nadi'  => 80,
            'suhu_tubuh'      => 36.7,
            'spo2'            => 105, // Melebihi batas maksimum 100
            'skor_gcs'        => 2,   // Di bawah batas minimum 3
            'kategori_triase' => 'Hijau - Non-Urgen',
            'keluhan_utama'   => 'Luka lecet ringan',
        ];

        $response = $this->postJson('/api/igd', $payloadInvalid);

        $response->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonValidationErrors(['spo2', 'skor_gcs']);
    }

    public function test_igd_dapat_memperbarui_status_disposisi(): void
    {
        $igd = LayananIgdTriage::create([
            'no_rm'           => 'RM-2026-0001',
            'waktu_masuk'     => '2026-12-13 08:30:00',
            'tekanan_darah'   => '110/70',
            'frekuensi_nadi'  => 95,
            'suhu_tubuh'      => 37.8,
            'spo2'            => 96,
            'skor_gcs'        => 15,
            'kategori_triase' => 'Kuning - Urgen',
            'keluhan_utama'   => 'Nyeri perut kanan bawah',
        ]);

        $response = $this->patchJson("/api/igd/{$igd->id_igd}/disposisi", [
            'status_lanjut' => 'Rujuk Ruang Operasi',
            'tindakan_awal' => 'Pemasangan infus RL dan puasa pra-operasi',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status_lanjut', 'Rujuk Ruang Operasi');
    }

    // =========================================================================
    // 2. PENGUJIAN SUB-MODUL RAWAT JALAN (FR-PM-02)
    // =========================================================================

    public function test_rawat_jalan_crud_dan_pembaruan_diagnosis(): void
    {
        $createResponse = $this->postJson('/api/rawat-jalan', [
            'id_kunjungan_antrian' => 102,
            'no_rm'                => 'RM-2026-0003',
            'id_dokter'            => 5,
            'nama_poliklinik'      => 'Poli Umum',
            'anamnesis_keluhan'    => 'Demam 3 hari disertai batuk kering',
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.status_pelayanan', 'Menunggu');

        $idRwj = $createResponse->json('data.id_rwj');

        $updateResponse = $this->putJson("/api/rawat-jalan/{$idRwj}", [
            'diagnosis_icd10'  => 'J06.9 - Acute upper respiratory infection',
            'tindakan_medis'   => 'Pemeriksaan fisik tenggorokan & edukasi istirahat',
            'status_pelayanan' => 'Selesai',
        ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.diagnosis_icd10', 'J06.9 - Acute upper respiratory infection')
            ->assertJsonPath('data.status_pelayanan', 'Selesai');
    }

    // =========================================================================
    // 3. PENGUJIAN SUB-MODUL RAWAT INAP, BED & CPPT (FR-PM-01 & FR-PM-03)
    // =========================================================================

    public function test_rawat_inap_admisi_mencegah_double_booking_cppt_dan_pulang(): void
    {
        $bed = MasterKamarBed::create([
            'kode_bed'        => 'K1-01',
            'nama_ruangan'    => 'Ruang Melati 1',
            'kelas_perawatan' => 'Kelas 1',
            'status_bed'      => 'Kosong',
        ]);

        // 1. Admisi pasien pertama harus berhasil dan mengubah status bed menjadi Terisi
        $admisi1 = $this->postJson('/api/rawat-inap/admisi', [
            'no_rm'       => 'RM-2026-0004',
            'id_bed'      => $bed->id_bed,
            'waktu_masuk' => '2026-12-13 10:00:00',
            'dpjp_dokter' => 2,
        ]);

        $admisi1->assertStatus(201)
            ->assertJsonPath('data.kamar_bed.status_bed', 'Terisi');

        $idRwi = $admisi1->json('data.id_rwi');

        // 2. Admisi pasien kedua pada bed yang sama harus ditolak dengan HTTP 409 Conflict
        $admisi2 = $this->postJson('/api/rawat-inap/admisi', [
            'no_rm'       => 'RM-2026-0005',
            'id_bed'      => $bed->id_bed,
            'waktu_masuk' => '2026-12-13 10:15:00',
            'dpjp_dokter' => 2,
        ]);

        $admisi2->assertStatus(409)
            ->assertJsonPath('status', 'error');

        // 3. Pencatatan CPPT harian (SOAP) selama pasien dirawat
        $cpptResponse = $this->postJson("/api/rawat-inap/{$idRwi}/cppt", [
            'waktu_catat'     => '2026-12-13 14:00:00',
            'id_pegawai'      => 11,
            'soap_subjective' => 'Pasien mengeluh nyeri berkurang',
            'soap_objective'  => 'TD 120/80 mmHg, Nadi 82x/menit, Suhu 36.8 C',
            'soap_assessment' => 'Kondisi klinis membaik',
            'soap_plan'       => 'Lanjutkan observasi tanda vital tiap 6 jam',
            'instruksi_medis' => 'Diet lunak',
        ]);

        $cpptResponse->assertStatus(201)
            ->assertJsonPath('data.id_rwi', $idRwi);

        // 4. Pemulangan pasien harus mengubah status_inap ke Selesai / Pulang dan bed menjadi Dibersihkan
        $pulangResponse = $this->patchJson("/api/rawat-inap/{$idRwi}/pulang", [
            'waktu_keluar' => '2026-12-14 11:00:00',
        ]);

        $pulangResponse->assertStatus(200)
            ->assertJsonPath('data.status_inap', 'Selesai / Pulang')
            ->assertJsonPath('data.kamar_bed.status_bed', 'Dibersihkan');
    }

    // =========================================================================
    // 4. PENGUJIAN SUB-MODUL RUANG OPERASI (FR-PM-05)
    // =========================================================================

    public function test_ruang_operasi_mencegah_bentrok_jadwal_dan_wajib_safety_checklist(): void
    {
        // 1. Buat jadwal operasi pertama di OK-01 pukul 09:00 - 11:00
        $jadwal1 = $this->postJson('/api/operasi', [
            'no_rm'                    => 'RM-2026-0006',
            'kode_ruang_ok'            => 'OK-01',
            'waktu_mulai'              => '2026-12-15 09:00:00',
            'waktu_selesai'            => '2026-12-15 11:00:00',
            'jenis_operasi'            => 'Appendektomi',
            'dokter_bedah'             => 3,
            'dokter_anestesi'          => 4,
            'surgical_safety_verified' => false,
        ]);

        $jadwal1->assertStatus(201);
        $idOperasi = $jadwal1->json('data.id_operasi');

        // 2. Jadwal kedua yang beririsan waktu di OK-01 (10:00 - 12:00) harus ditolak
        $jadwalBentrok = $this->postJson('/api/operasi', [
            'no_rm'           => 'RM-2026-0007',
            'kode_ruang_ok'   => 'OK-01',
            'waktu_mulai'     => '2026-12-15 10:00:00',
            'waktu_selesai'   => '2026-12-15 12:00:00',
            'jenis_operasi'   => 'Herniotomi',
            'dokter_bedah'    => 3,
            'dokter_anestesi' => 4,
        ]);

        $jadwalBentrok->assertStatus(422)
            ->assertJsonPath('status', 'error');

        // 3. Ubah status menjadi Berlangsung TANPA verifikasi checklist harus ditolak
        $startGagal = $this->patchJson("/api/operasi/{$idOperasi}/status", [
            'status_operasi' => 'Berlangsung',
        ]);

        $startGagal->assertStatus(422);

        // 4. Ubah status menjadi Berlangsung DENGAN verifikasi checklist harus berhasil
        $startBerhasil = $this->patchJson("/api/operasi/{$idOperasi}/status", [
            'status_operasi'           => 'Berlangsung',
            'surgical_safety_verified' => true,
        ]);

        $startBerhasil->assertStatus(200)
            ->assertJsonPath('data.status_operasi', 'Berlangsung')
            ->assertJsonPath('data.surgical_safety_verified', true);
    }

    // =========================================================================
    // 5. PENGUJIAN INTEGRASI RIWAYAT & SOFT DELETE (FR-INT-01 & FR-AUD-03)
    // =========================================================================

    public function test_endpoint_riwayat_integrasi_dan_soft_delete_berjalan_sesuai_aturan(): void
    {
        $rwj = LayananRawatJalan::create([
            'no_rm'             => 'RM-2026-0099',
            'id_dokter'         => 1,
            'nama_poliklinik'   => 'Poli Penyakit Dalam',
            'anamnesis_keluhan' => 'Kontrol rutin',
            'status_pelayanan'  => 'Selesai',
        ]);

        // Cek endpoint agregasi untuk Kelompok 8 (Rekam Medis)
        $riwayatResponse = $this->getJson('/api/pelayanan-medis/riwayat/RM-2026-0099');
        $riwayatResponse->assertStatus(200)
            ->assertJsonPath('data.no_rm', 'RM-2026-0099')
            ->assertJsonCount(1, 'data.rawat_jalan');

        // Cek larangan hard delete (data harus tetap ada di DB dengan deleted_at terisi)
        $deleteResponse = $this->deleteJson("/api/rawat-jalan/{$rwj->id_rwj}");
        $deleteResponse->assertStatus(200);

        $this->assertSoftDeleted('layanan_rawat_jalan', [
            'id_rwj' => $rwj->id_rwj,
        ]);
    }
}