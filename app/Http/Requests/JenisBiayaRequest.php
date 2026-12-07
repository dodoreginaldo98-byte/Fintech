<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisBiayaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'    => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'tipe'    => ['required', 'in:bulanan,tahunan,sekali'],
            'aktif'   => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'    => 'Nama jenis biaya wajib diisi.',
            'nominal.required' => 'Nominal biaya wajib diisi.',
            'nominal.numeric'  => 'Nominal biaya harus berupa angka.',
            'nominal.min'      => 'Nominal biaya tidak boleh kurang dari 0.',
            'tipe.required'    => 'Tipe tagihan wajib dipilih.',
            'tipe.in'          => 'Tipe tagihan tidak valid.',
        ];
    }
}