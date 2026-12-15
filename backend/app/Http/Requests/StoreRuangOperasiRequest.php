<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRuangOperasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_rm'                    => ['required', 'string', 'max:20'],
            'id_rekam_medis'           => ['nullable', 'integer'],
            'kode_ruang_ok'            => ['required', 'in:OK-01,OK-02'],
            'waktu_mulai'              => ['required', 'date'],
            'waktu_selesai'            => ['required', 'date', 'after:waktu_mulai'],
            'jenis_operasi'            => ['required', 'string', 'max:255'],
            'dokter_bedah'             => ['required', 'integer'],
            'dokter_anestesi'          => ['required', 'integer'],
            'surgical_safety_verified' => ['nullable', 'boolean'],
            'laporan_operasi'          => ['nullable', 'string'],
        ];
    }
}