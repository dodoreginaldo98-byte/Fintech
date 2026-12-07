<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'kelas_id'        => ['nullable', 'exists:kelas,id'],
            'jenis_biaya_id'  => ['required', 'exists:jenis_biaya,id'],
            'periode'         => ['required', 'string', 'max:20'],
            'jatuh_tempo'     => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'jenis_biaya_id.required'  => 'Jenis biaya wajib dipilih.',
            'periode.required'         => 'Periode tagihan wajib diisi (misal: 2026-12).',
            'jatuh_tempo.required'     => 'Tanggal jatuh tempo wajib diisi.',
        ];
    }
}