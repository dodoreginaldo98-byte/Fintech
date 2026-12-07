<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'kode_pembayaran',
        'tagihan_id',
        'jumlah_bayar',
        'metode',
        'kode_referensi',
        'tanggal_bayar',
        'status',
        'diverifikasi_oleh',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function transaksiKeuangan()
    {
        return $this->hasOne(TransaksiKeuangan::class, 'pembayaran_id');
    }
}