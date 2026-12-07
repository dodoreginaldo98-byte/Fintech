<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use App\Services\RealisasiAnggaranService;
use Illuminate\Http\Request;

class MonitoringRealisasiController extends Controller
{
    public function __construct(protected RealisasiAnggaranService $realisasiService) {}

    public function index(Request $request)
    {
        $tahunAjaranId     = $request->query('tahun_ajaran_id');
        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();

        $hasil       = $this->realisasiService->hitungRealisasiPerTahunAjaran($tahunAjaranId ? (int) $tahunAjaranId : null);
        $tahunAjaran = $hasil['tahun_ajaran'];
        $items       = $hasil['items'];

        // Siapkan data khusus grafik batang pengeluaran
        $pengeluaranItems = $items->where('tipe', 'pengeluaran')->values();

        return view('keuangan.monitoring.index', compact(
            'daftarTahunAjaran', 'tahunAjaran', 'items', 'pengeluaranItems'
        ));
    }
}