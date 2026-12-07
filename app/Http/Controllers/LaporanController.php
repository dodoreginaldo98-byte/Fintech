<?php

namespace App\Http\Controllers;

use App\Models\PengaturanSekolah;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TransaksiKeuangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Halaman Laporan Arus Kas (Filter rentang tanggal)
     */
    public function arusKas(Request $request)
    {
        $tanggalMulai = $request->query('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->query('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        $transaksi = TransaksiKeuangan::with(['posAnggaran', 'pembuat'])
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalAkhir)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $totalPemasukan   = $transaksi->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoPeriode     = $totalPemasukan - $totalPengeluaran;

        return view('laporan.arus-kas', compact(
            'transaksi',
            'tanggalMulai',
            'tanggalAkhir',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoPeriode'
        ));
    }

    /**
     * Ekspor Laporan Arus Kas ke PDF
     */
    public function arusKasPdf(Request $request)
    {
        $tanggalMulai = $request->query('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->query('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        $transaksi = TransaksiKeuangan::with('posAnggaran')
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalAkhir)
            ->orderBy('tanggal')
            ->get();

        $totalPemasukan   = $transaksi->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoPeriode     = $totalPemasukan - $totalPengeluaran;
        $sekolah          = PengaturanSekolah::first();

        $pdf = Pdf::loadView('laporan.pdf.arus-kas', compact(
            'transaksi', 'tanggalMulai', 'tanggalAkhir', 'totalPemasukan', 'totalPengeluaran', 'saldoPeriode', 'sekolah'
        ))->setPaper('a4', 'landscape');

        return $pdf->stream("Laporan-Arus-Kas-{$tanggalMulai}-sd-{$tanggalAkhir}.pdf");
    }

    /**
     * Ekspor Laporan Arus Kas ke Excel (CSV kompatibel Excel)
     */
    public function arusKasExcel(Request $request)
    {
        $tanggalMulai = $request->query('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = $request->query('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        $transaksi = TransaksiKeuangan::with('posAnggaran')
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalAkhir)
            ->orderBy('tanggal')
            ->get();

        $namaFile = "Laporan-Arus-Kas-{$tanggalMulai}-sd-{$tanggalAkhir}.csv";

        return response()->streamDownload(function () use ($transaksi) {
            $handle = fopen('php://output', 'w');
            // Tambahkan BOM UTF-8 agar karakter dan format kolom terbaca rapi di Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Kode Transaksi', 'Tanggal', 'Jenis', 'Kode Pos', 'Nama Pos Anggaran', 'Keterangan', 'Nominal (Rp)'], ';');

            foreach ($transaksi as $row) {
                fputcsv($handle, [
                    $row->kode,
                    format_tanggal($row->tanggal),
                    strtoupper($row->jenis),
                    $row->posAnggaran->kode ?? '-',
                    $row->posAnggaran->nama ?? '-',
                    $row->keterangan,
                    (float) $row->jumlah,
                ], ';');
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Halaman Laporan Bulanan, Tahunan & Rekap Tunggakan
     */
    public function periodik(Request $request)
    {
        $mode          = $request->query('mode', 'bulanan'); // bulanan | tahunan | tunggakan
        $bulan         = (int) $request->query('bulan', now()->month);
        $tahun         = (int) $request->query('tahun', now()->year);
        $tahunAjaranId = $request->query('tahun_ajaran_id');

        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();
        if (!$tahunAjaranId && $daftarTahunAjaran->isNotEmpty()) {
            $tahunAjaranId = $daftarTahunAjaran->first()->id;
        }

        $rekapPos       = collect();
        $rekapTunggakan = collect();
        $totalMasuk     = 0;
        $totalKeluar    = 0;

        if ($mode === 'tunggakan') {
            $rekapTunggakan = Siswa::with(['kelas', 'tagihan' => function ($q) {
                $q->menunggak()
                  ->with('jenisBiaya')
                  ->withSum(['pembayaran as total_terbayar' => fn ($sub) => $sub->where('status', 'berhasil')], 'jumlah_bayar');
            }])
            ->whereHas('tagihan', fn ($q) => $q->menunggak())
            ->get()
            ->map(function ($siswa) {
                $siswa->total_tunggakan = $siswa->tagihan->sum(fn ($t) => max(0, $t->jumlah - ($t->total_terbayar ?? 0)));
                return $siswa;
            })
            ->sortByDesc('total_tunggakan')
            ->values();
        } else {
            $query = TransaksiKeuangan::with('posAnggaran');

            if ($mode === 'bulanan') {
                $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            } else {
                $query->where('tahun_ajaran_id', $tahunAjaranId);
            }

            $transaksiList = $query->get();

            $rekapPos = $transaksiList->groupBy('pos_anggaran_id')->map(function ($group) {
                $pos = $group->first()->posAnggaran;
                return (object) [
                    'kode'       => $pos->kode,
                    'nama'       => $pos->nama,
                    'tipe'       => $pos->tipe,
                    'jumlah_trx' => $group->count(),
                    'total'      => $group->sum('jumlah'),
                ];
            })->sortBy('kode')->values();

            $totalMasuk  = $transaksiList->where('jenis', 'pemasukan')->sum('jumlah');
            $totalKeluar = $transaksiList->where('jenis', 'pengeluaran')->sum('jumlah');
        }

        return view('laporan.periodik', compact(
            'mode',
            'bulan',
            'tahun',
            'tahunAjaranId',
            'daftarTahunAjaran',
            'rekapPos',
            'rekapTunggakan',
            'totalMasuk',
            'totalKeluar'
        ));
    }

    /**
     * Ekspor Laporan Periodik (Bulanan/Tahunan/Tunggakan) ke PDF
     */
    public function periodikPdf(Request $request)
    {
        // Gunakan ulang logika query dari method periodik
        $response = $this->periodik($request);
        $data     = $response->getData();
        $data['sekolah'] = PengaturanSekolah::first();

        $pdf = Pdf::loadView('laporan.pdf.periodik', $data);
        return $pdf->stream("Laporan-Keuangan-{$data['mode']}.pdf");
    }

    /**
     * Ekspor Laporan Periodik ke Excel (CSV)
     */
    public function periodikExcel(Request $request)
    {
        $response = $this->periodik($request);
        $data     = $response->getData();
        $mode     = $data['mode'];

        return response()->streamDownload(function () use ($data, $mode) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($mode === 'tunggakan') {
                fputcsv($handle, ['NIS', 'Nama Siswa', 'Kelas', 'Jumlah Tagihan Menunggak', 'Total Tunggakan (Rp)'], ';');
                foreach ($data['rekapTunggakan'] as $s) {
                    fputcsv($handle, [
                        $s->nis,
                        $s->nama,
                        $s->kelas->nama_kelas ?? '-',
                        $s->tagihan->count(),
                        (float) $s->total_tunggakan,
                    ], ';');
                }
            } else {
                fputcsv($handle, ['Kode Pos', 'Nama Pos Anggaran', 'Tipe', 'Jumlah Transaksi', 'Total Nominal (Rp)'], ';');
                foreach ($data['rekapPos'] as $row) {
                    fputcsv($handle, [
                        $row->kode,
                        $row->nama,
                        strtoupper($row->tipe),
                        $row->jumlah_trx,
                        (float) $row->total,
                    ], ';');
                }
            }

            fclose($handle);
        }, "Laporan-Keuangan-{$mode}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}