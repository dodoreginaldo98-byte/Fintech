<?php

namespace App\Services;

use App\Models\Anggaran;
use App\Models\TahunAjaran;
use Illuminate\Support\Collection;

class RealisasiAnggaranService
{
    /**
     * Menghitung anggaran, realisasi, sisa, persentase serapan, dan status
     * untuk setiap pos anggaran pada tahun ajaran tertentu.
     */
    public function hitungRealisasiPerTahunAjaran(?int $tahunAjaranId = null): array
    {
        $tahunAjaran = $tahunAjaranId
            ? TahunAjaran::find($tahunAjaranId)
            : TahunAjaran::aktif()->first() ?? TahunAjaran::latest()->first();

        if (!$tahunAjaran) {
            return [
                'tahun_ajaran' => null,
                'items'        => collect(),
            ];
        }

        // Ambil daftar anggaran pada tahun ajaran terpilih beserta total realisasi transaksinya
        $daftarAnggaran = Anggaran::with('posAnggaran')
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->get()
            ->map(function ($item) use ($tahunAjaran) {
                $realisasi = $item->posAnggaran->transaksiKeuangan()
                    ->where('tahun_ajaran_id', $tahunAjaran->id)
                    ->sum('jumlah');

                $anggaran = (float) $item->jumlah_anggaran;
                $realisasi = (float) $realisasi;
                $sisa = $anggaran - $realisasi;
                $persen = $anggaran > 0 ? round(($realisasi / $anggaran) * 100, 1) : 0;

                // Aturan Bisnis No. 3:
                // <80% aman (hijau), 80-100% hampir habis (kuning), >100% melebihi anggaran (merah)
                $status = 'aman';
                $warna  = 'success';
                $label  = 'Aman (< 80%)';

                if ($item->posAnggaran->tipe === 'pengeluaran') {
                    if ($persen > 100) {
                        $status = 'melebihi';
                        $warna  = 'danger';
                        $label  = 'Melebihi Anggaran';
                    } elseif ($persen >= 80) {
                        $status = 'hampir_habis';
                        $warna  = 'warning';
                        $label  = 'Hampir Habis';
                    }
                } else {
                    // Untuk pos pemasukan, >=100% berarti target tercapai
                    if ($persen >= 100) {
                        $status = 'tercapai';
                        $warna  = 'success';
                        $label  = 'Target Tercapai';
                    } elseif ($persen >= 80) {
                        $status = 'mendekati';
                        $warna  = 'info';
                        $label  = 'Mendekati Target';
                    } else {
                        $status = 'berjalan';
                        $warna  = 'secondary';
                        $label  = 'Dalam Proses';
                    }
                }

                return (object) [
                    'id'              => $item->id,
                    'pos_anggaran_id' => $item->pos_anggaran_id,
                    'kode'            => $item->posAnggaran->kode,
                    'nama_pos'        => $item->posAnggaran->nama,
                    'tipe'            => $item->posAnggaran->tipe,
                    'anggaran'        => $anggaran,
                    'realisasi'       => $realisasi,
                    'sisa'            => $sisa,
                    'persen'          => $persen,
                    'status'          => $status,
                    'warna'           => $warna,
                    'label'           => $label,
                ];
            })
            ->sortBy('kode')
            ->values();

        return [
            'tahun_ajaran' => $tahunAjaran,
            'items'        => $daftarAnggaran,
        ];
    }
}