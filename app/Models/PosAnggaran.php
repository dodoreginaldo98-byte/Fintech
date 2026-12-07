<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PosAnggaran extends Model
{
    use SoftDeletes;

    protected $table = 'pos_anggaran';

    protected $fillable = [
        'kode',
        'nama',
        'tipe',
    ];

    public function anggaran()
    {
        return $this->hasMany(Anggaran::class, 'pos_anggaran_id');
    }

    public function transaksiKeuangan()
    {
        return $this->hasMany(TransaksiKeuangan::class, 'pos_anggaran_id');
    }
}