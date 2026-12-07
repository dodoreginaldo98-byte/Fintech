<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggaran extends Model
{
    protected $table = 'anggaran';

    protected $fillable = [
        'tahun_ajaran_id',
        'pos_anggaran_id',
        'jumlah_anggaran',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_anggaran' => 'decimal:2',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function posAnggaran()
    {
        return $this->belongsTo(PosAnggaran::class, 'pos_anggaran_id');
    }
}