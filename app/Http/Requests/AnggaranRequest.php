<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $anggaranId = $this->route('anggaran')?->id;

        return [
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'pos_anggaran_id' => [
                'required',
                'exists:pos_anggaran,id',
                Rule::unique('anggaran', 'pos_anggaran_id')
                    ->where('tahun_ajaran_id', $this->tahun_ajaran_id)
                    ->ignore($anggaranId),
            ],
            'jumlah_anggaran' => ['required', 'numeric', 'min:0'],
            'keterangan'      => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'pos_anggaran_id.required' => 'Pos anggaran wajib dipilih.',
            'pos_anggaran_id.unique'   => 'Pos anggaran ini sudah memiliki pagu anggaran pada tahun ajaran tersebut.',
            'jumlah_anggaran.required' => 'Nominal anggaran wajib diisi.',
            'jumlah_anggaran.min'      => 'Nominal anggaran tidak boleh negatif.',
        ];
    }
}