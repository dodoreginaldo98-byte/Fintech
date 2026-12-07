<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TransaksiKeuangan;
use App\Services\RealisasiAnggaranService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected RealisasiAnggaranService $realisasiService) {}

    public function index(Request $request)
    {
        $role = $request->user()->role;

        if ($role === 'orangtua') {
            $ringkasan = [
                'total_tagihan_aktif' => 300000,
                'sudah_dibayar'       => 1500000,
                'status_terakhir'     => 'Belum Lunas (1 Bulan)',
            ];
            return view('dashboard.orangtua', compact('ringkasan'));
        }

        // 1. Hitung 4 Kartu Ringkasan dari Database
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $pemasukanBulanIni = TransaksiKeuangan::where('jenis', 'pemasukan')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        $pengeluaranBulanIni = TransaksiKeuangan::where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        $totalSemuaPemasukan   = TransaksiKeuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $totalSemuaPengeluaran = TransaksiKeuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoKas              = $totalSemuaPemasukan - $totalSemuaPengeluaran;

        // Total tunggakan (tagihan lewat jatuh tempo & belum lunas dikurangi cicilan berhasil)
        $tagihanMenunggak = Tagihan::menunggak()
            ->withSum(['pembayaran as total_terbayar' => fn ($q) => $q->where('status', 'berhasil')], 'jumlah_bayar')
            ->get();

        $totalTunggakan = $tagihanMenunggak->sum(fn ($t) => max(0, $t->jumlah - ($t->total_terbayar ?? 0)));

        $ringkasan = [
            'pemasukan_bulan_ini'   => $pemasukanBulanIni,
            'pengeluaran_bulan_ini' => $pengeluaranBulanIni,
            'saldo_kas'             => $saldoKas,
            'total_tunggakan'       => $totalTunggakan,
        ];

        // 2. Data Grafik Pemasukan vs Pengeluaran 6 Bulan Terakhir
        $labelBulan       = [];
        $dataPemasukan    = [];
        $dataPengeluaran  = [];

        for ($i = 5; $i >= 0; $i--) {
            $tgl = now()->subMonths($i);
            $labelBulan[] = $tgl->translatedFormat('M Y');

            $dataPemasukan[] = (float) TransaksiKeuangan::where('jenis', 'pemasukan')
                ->whereMonth('tanggal', $tgl->month)
                ->whereYear('tanggal', $tgl->year)
                ->sum('jumlah');

            $dataPengeluaran[] = (float) TransaksiKeuangan::where('jenis', 'pengeluaran')
                ->whereMonth('tanggal', $tgl->month)
                ->whereYear('tanggal', $tgl->year)
                ->sum('jumlah');
        }

        // 3. Progress Bar Realisasi Anggaran Tahun Ajaran Aktif
        $hasilRealisasi    = $this->realisasiService->hitungRealisasiPerTahunAjaran();
        $realisasiAnggaran = $hasilRealisasi['items']->where('tipe', 'pengeluaran')->values();

        // 4. Top 5 Siswa dengan Tunggakan Terbesar
        $tunggakanTerbesar = Siswa::with(['kelas', 'tagihan' => function ($q) {
                $q->menunggak()
                  ->withSum(['pembayaran as total_terbayar' => fn ($sub) => $sub->where('status', 'berhasil')], 'jumlah_bayar');
            }])
            ->whereHas('tagihan', fn ($q) => $q->menunggak())
            ->get()
            ->map(function ($siswa) {
                $siswa->total_tunggakan = $siswa->tagihan->sum(fn ($t) => max(0, $t->jumlah - ($t->total_terbayar ?? 0)));
                $siswa->jumlah_item     = $siswa->tagihan->count();
                return $siswa;
            })
            ->sortByDesc('total_tunggakan')
            ->take(5)
            ->values();

        return view('dashboard.index', compact(
            'ringkasan',
            'labelBulan',
            'dataPemasukan',
            'dataPengeluaran',
            'realisasiAnggaran',
            'tunggakanTerbesar'
        ));
    }
}