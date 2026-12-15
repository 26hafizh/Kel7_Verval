<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRawatJalanRequest extends FormRequest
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
            'id_dokter'            => ['required', 'integer'],
            'id_rekam_medis'       => ['nullable', 'integer'],
            'nama_poliklinik'      => ['required', 'string', 'max:100'],
            'anamnesis_keluhan'    => ['required', 'string'],
            'diagnosis_icd10'      => ['nullable', 'string', 'max:100'],
            'tindakan_medis'       => ['nullable', 'string'],
            'status_pelayanan'     => ['nullable', 'in:Menunggu,Diperiksa,Selesai'],
        ];
    }
}