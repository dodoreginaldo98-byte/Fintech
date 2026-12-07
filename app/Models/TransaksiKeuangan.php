<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransaksiKeuangan extends Model
{
    use SoftDeletes;

    protected $table = 'transaksi_keuangan';

    protected $fillable = [
        'kode',
        'tanggal',
        'jenis',
        'pos_anggaran_id',
        'tahun_ajaran_id',
        'jumlah',
        'keterangan',
        'pembayaran_id',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
    ];

    public function posAnggaran()
    {
        return $this->belongsTo(PosAnggaran::class, 'pos_anggaran_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function buktiTransaksi()
    {
        return $this->hasMany(BuktiTransaksi::class, 'transaksi_keuangan_id');
    }
}