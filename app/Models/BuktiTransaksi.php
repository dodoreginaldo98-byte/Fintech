<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiTransaksi extends Model
{
    protected $table = 'bukti_transaksi';

    protected $fillable = [
        'transaksi_keuangan_id',
        'nama_file',
        'path',
        'tipe_file',
        'ukuran',
    ];

    public function transaksiKeuangan()
    {
        return $this->belongsTo(TransaksiKeuangan::class, 'transaksi_keuangan_id');
    }
}