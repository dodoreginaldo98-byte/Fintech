<?php

namespace App\Http\Controllers;

use App\Http\Requests\PembayaranManualRequest;
use App\Models\Pembayaran;
use App\Models\PengaturanSekolah;
use App\Models\Tagihan;
use App\Services\PembayaranService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct(protected PembayaranService $pembayaranService) {}

    public function index(Request $request)
    {
        $cari   = $request->query('cari');
        $status = $request->query('status');
        $metode = $request->query('metode');

        $pembayaran = Pembayaran::with(['tagihan.siswa.kelas', 'tagihan.jenisBiaya', 'verifikator'])
            ->when($cari, function ($q) use ($cari) {
                $q->where('kode_pembayaran', 'like', "%{$cari}%")
                  ->orWhereHas('tagihan.siswa', function ($sub) use ($cari) {
                      $sub->where('nama', 'like', "%{$cari}%")
                          ->orWhere('nis', 'like', "%{$cari}%");
                  });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($metode, fn ($q) => $q->where('metode', $metode))
            ->latest('tanggal_bayar')
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.pembayaran.index', compact('pembayaran', 'cari', 'status', 'metode'));
    }

    public function create(Request $request)
    {
        $tagihanIdTerpilih = $request->query('tagihan_id');

        // Ambil daftar tagihan yang belum lunas
        $daftarTagihan = Tagihan::with(['siswa.kelas', 'jenisBiaya'])
            ->withSum(['pembayaran as total_terbayar' => function ($q) {
                $q->where('status', 'berhasil');
            }], 'jumlah_bayar')
            ->where('status', '!=', 'lunas')
            ->orderBy('jatuh_tempo')
            ->get();

        return view('keuangan.pembayaran.create', compact('daftarTagihan', 'tagihanIdTerpilih'));
    }

    public function store(PembayaranManualRequest $request)
    {
        try {
            $pembayaran = $this->pembayaranService->catatPembayaranTunai(
                $request->validated(),
                auth()->id()
            );

            return redirect()->route(auth()->user()->role . '.pembayaran.index')
                ->with('sukses', "Pembayaran tunai ({$pembayaran->kode_pembayaran}) berhasil dicatat dan masuk ke transaksi kas.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'aksi' => ['required', 'in:berhasil,gagal'],
        ]);

        try {
            $this->pembayaranService->verifikasiPembayaran($pembayaran, $request->aksi, auth()->id());

            $pesan = $request->aksi === 'berhasil'
                ? "Pembayaran {$pembayaran->kode_pembayaran} berhasil diverifikasi dan dicatat ke kas."
                : "Pembayaran {$pembayaran->kode_pembayaran} ditandai gagal.";

            return back()->with('sukses', $pesan);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function kwitansiPdf(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'berhasil') {
            return back()->with('error', 'Kwitansi hanya tersedia untuk pembayaran yang berstatus berhasil.');
        }

        $pembayaran->load(['tagihan.siswa.kelas', 'tagihan.jenisBiaya', 'tagihan.tahunAjaran', 'verifikator']);
        $sekolah = PengaturanSekolah::first();

        $pdf = Pdf::loadView('keuangan.pembayaran.kwitansi-pdf', compact('pembayaran', 'sekolah'));
        return $pdf->stream("Kwitansi-{$pembayaran->kode_pembayaran}.pdf");
    }
}