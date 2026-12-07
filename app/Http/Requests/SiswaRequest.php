<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswaId = $this->route('siswa')?->id;

        return [
            'nis'           => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswaId)],
            'nama'          => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'kelas_id'      => ['required', 'exists:kelas,id'],
            'orang_tua_id'  => ['nullable', 'exists:users,id'],
            'no_hp'         => ['nullable', 'string', 'max:20'],
            'tanggal_masuk' => ['required', 'date'],
            'status'        => ['required', 'in:aktif,lulus,keluar'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required'           => 'NIS siswa wajib diisi.',
            'nis.unique'             => 'NIS tersebut sudah terdaftar pada siswa lain.',
            'nama.required'          => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'kelas_id.required'      => 'Kelas wajib dipilih.',
            'kelas_id.exists'        => 'Kelas yang dipilih tidak ditemukan.',
            'orang_tua_id.exists'    => 'Akun orang tua tidak valid.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'status.required'        => 'Status siswa wajib dipilih.',
        ];
    }
}