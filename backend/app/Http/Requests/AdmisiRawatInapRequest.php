<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdmisiRawatInapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_rm'          => ['required', 'string', 'max:20'],
            'id_bed'         => ['required', 'integer', 'exists:master_kamar_bed,id_bed'],
            'id_rekam_medis' => ['nullable', 'integer'],
            'waktu_masuk'    => ['required', 'date'],
            'dpjp_dokter'    => ['required', 'integer'],
        ];
    }
}