<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';

    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'aktif',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'aktif' => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'tahun_ajaran_id');
    }

    public function anggaran()
    {
        return $this->hasMany(Anggaran::class, 'tahun_ajaran_id');
    }

    public function transaksiKeuangan()
    {
        return $this->hasMany(TransaksiKeuangan::class, 'tahun_ajaran_id');
    }
}