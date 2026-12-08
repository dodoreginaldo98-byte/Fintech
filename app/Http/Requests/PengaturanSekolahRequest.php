<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengaturanSekolahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
    {
        return [
            'nama_sekolah'   => ['required', 'string', 'max:150'],
            'alamat'         => ['required', 'string', 'max:255'],
            'telepon'        => ['nullable', 'string', 'max:30'],
            'email'          => ['nullable', 'email', 'max:100'],
            'kepala_sekolah' => ['nullable', 'string', 'max:100'],
            'logo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
   public function messages(): array
    {
        return [
            'nama_sekolah.required' => 'Nama sekolah wajib diisi.',
            'alamat.required'       => 'Alamat sekolah wajib diisi.',
            'logo.image'            => 'File logo harus berupa gambar.',
            'logo.mimes'            => 'Format logo harus JPG atau PNG.',
            'logo.max'              => 'Ukuran file logo maksimal 2 MB.',
        ];
    }
}