<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PembayaranManualRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tagihan_id'     => ['required', 'exists:tagihan,id'],
            'jumlah_bayar'   => ['required', 'numeric', 'min:1000'],
            'tanggal_bayar'  => ['required', 'date'],
            'kode_referensi' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'tagihan_id.required'    => 'Tagihan siswa wajib dipilih.',
            'jumlah_bayar.required'  => 'Jumlah pembayaran wajib diisi.',
            'jumlah_bayar.min'       => 'Jumlah pembayaran minimal Rp 1.000.',
            'tanggal_bayar.required' => 'Tanggal pembayaran wajib diisi.',
        ];
    }
}