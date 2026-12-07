<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tagihan extends Model
{
    use SoftDeletes;

    protected $table = 'tagihan';

    protected $fillable = [
        'nomor_tagihan',
        'siswa_id',
        'jenis_biaya_id',
        'tahun_ajaran_id',
        'periode',
        'jumlah',
        'jatuh_tempo',
        'status',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'jatuh_tempo' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function jenisBiaya()
    {
        return $this->belongsTo(JenisBiaya::class, 'jenis_biaya_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'tagihan_id');
    }

    // Scope untuk tagihan yang sudah lewat jatuh tempo dan belum lunas
    public function scopeMenunggak($query)
    {
        return $query->where('status', '!=', 'lunas')
                     ->whereDate('jatuh_tempo', '<', now());
    }
}