<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCpptRwiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'waktu_catat'     => ['required', 'date'],
            'id_pegawai'      => ['required', 'integer'],
            'soap_subjective' => ['required', 'string'],
            'soap_objective'  => ['required', 'string'],
            'soap_assessment' => ['required', 'string'],
            'soap_plan'       => ['required', 'string'],
            'instruksi_medis' => ['nullable', 'string'],
        ];
    }
}