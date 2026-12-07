<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisBiaya extends Model
{
    use SoftDeletes;

    protected $table = 'jenis_biaya';

    protected $fillable = [
        'nama',
        'nominal',
        'tipe',
        'aktif',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'jenis_biaya_id');
    }
}