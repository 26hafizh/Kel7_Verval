<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIgdTriageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kunjungan_antrian' => ['nullable', 'integer'],
            'no_rm'                => ['required', 'string', 'max:20'],
            'id_rekam_medis'       => ['nullable', 'integer'],
            'waktu_masuk'          => ['required', 'date'],
            'tekanan_darah'        => ['required', 'string', 'max:20'],
            'frekuensi_nadi'       => ['required', 'integer', 'min:1'],
            'suhu_tubuh'           => ['required', 'numeric', 'gt:0'],
            'spo2'                 => ['required', 'integer', 'between:0,100'],
            'skor_gcs'             => ['required', 'integer', 'between:3,15'],
            'kategori_triase'      => ['required', 'in:Merah - Resusitasi,Kuning - Urgen,Hijau - Non-Urgen,Hitam - Meninggal'],
            'keluhan_utama'        => ['required', 'string'],
            'tindakan_awal'        => ['nullable', 'string'],
            'status_lanjut'        => ['nullable', 'in:Ditangani IGD,Rawat Jalan,Transfer Rawat Inap,Rujuk Ruang Operasi,Pulang'],
        ];
    }
}