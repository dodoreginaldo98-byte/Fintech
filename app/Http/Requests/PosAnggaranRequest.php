<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PosAnggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $posId = $this->route('pos_anggaran')?->id;

        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('pos_anggaran', 'kode')->ignore($posId)],
            'nama' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:pemasukan,pengeluaran'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode pos anggaran wajib diisi (misal: OUT-01).',
            'kode.unique'   => 'Kode pos anggaran sudah digunakan.',
            'nama.required' => 'Nama pos anggaran wajib diisi.',
            'tipe.required' => 'Tipe pos anggaran wajib dipilih.',
        ];
    }
}