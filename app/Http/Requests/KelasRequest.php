<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kelas' => ['required', 'string', 'max:50'],
            'tingkat'    => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kelas.required' => 'Nama kelas wajib diisi (misal: VII-A atau X IPA 1).',
            'tingkat.required'    => 'Tingkat kelas wajib diisi (misal: VII atau X).',
        ];
    }
}