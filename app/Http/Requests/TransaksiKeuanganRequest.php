<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransaksiKeuanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal'         => ['required', 'date'],
            'jenis'           => ['required', 'in:pemasukan,pengeluaran'],
            'pos_anggaran_id' => ['required', 'exists:pos_anggaran,id'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'jumlah'          => ['required', 'numeric', 'min:100'],
            'keterangan'      => ['required', 'string', 'max:500'],
            'bukti'           => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required'         => 'Tanggal transaksi wajib diisi.',
            'jenis.required'           => 'Jenis transaksi wajib dipilih.',
            'pos_anggaran_id.required' => 'Pos anggaran wajib dipilih.',
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'jumlah.required'          => 'Nominal transaksi wajib diisi.',
            'jumlah.min'               => 'Nominal transaksi minimal Rp 100.',
            'keterangan.required'      => 'Keterangan transaksi wajib diisi.',
            'bukti.mimes'              => 'File bukti harus berformat JPG, PNG, atau PDF.',
            'bukti.max'                => 'Ukuran file bukti maksimal 2 MB.',
        ];
    }
}