<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateTagihanRequest;
use App\Models\JenisBiaya;
use App\Models\Kelas;
use App\Models\PengaturanSekolah;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Services\TagihanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function __construct(protected TagihanService $tagihanService) {}

    public function index(Request $request)
    {
        $cari    = $request->query('cari');
        $kelasId = $request->query('kelas_id');
        $status  = $request->query('status');
        $periode = $request->query('periode');

        $tagihan = Tagihan::with(['siswa.kelas', 'jenisBiaya'])
            ->withSum(['pembayaran as total_terbayar' => function ($q) {
                $q->where('status', 'berhasil');
            }], 'jumlah_bayar')
            ->when($cari, function ($q) use ($cari) {
                $q->where('nomor_tagihan', 'like', "%{$cari}%")
                  ->orWhereHas('siswa', function ($sub) use ($cari) {
                      $sub->where('nama', 'like', "%{$cari}%")
                          ->orWhere('nis', 'like', "%{$cari}%");
                  });
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->whereHas('siswa', fn ($sub) => $sub->where('kelas_id', $kelasId));
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($periode, fn ($q) => $q->where('periode', 'like', "%{$periode}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('keuangan.tagihan.index', compact('tagihan', 'daftarKelas', 'cari', 'kelasId', 'status', 'periode'));
    }

    public function createGenerate()
    {
        $tahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();
        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $jenisBiaya  = JenisBiaya::where('aktif', true)->orderBy('nama')->get();

        return view('keuangan.tagihan.generate', compact('tahunAjaran', 'daftarKelas', 'jenisBiaya'));
    }

    public function storeGenerate(GenerateTagihanRequest $request)
    {
        $hasil = $this->tagihanService->generateMassal($request->validated());

        $pesan = "Generate selesai: {$hasil['berhasil']} tagihan baru berhasil dibuat";
        if ($hasil['dilewati'] > 0) {
            $pesan .= " ({$hasil['dilewati']} dilewati karena tagihan sudah ada).";
        } else {
            $pesan .= '.';
        }

        return redirect()->route(auth()->user()->role . '.tagihan.index')
            ->with('sukses', $pesan);
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['siswa.kelas', 'siswa.orangTua', 'jenisBiaya', 'tahunAjaran', 'pembayaran.verifikator']);
        $totalTerbayar = $tagihan->pembayaran->where('status', 'berhasil')->sum('jumlah_bayar');
        $sisaTagihan   = max(0, $tagihan->jumlah - $totalTerbayar);

        return view('keuangan.tagihan.show', compact('tagihan', 'totalTerbayar', 'sisaTagihan'));
    }

    public function cetakPdf(Tagihan $tagihan)
    {
        $tagihan->load(['siswa.kelas', 'jenisBiaya', 'tahunAjaran', 'pembayaran']);
        $sekolah = PengaturanSekolah::first();
        $totalTerbayar = $tagihan->pembayaran->where('status', 'berhasil')->sum('jumlah_bayar');

        $pdf = Pdf::loadView('keuangan.tagihan.pdf', compact('tagihan', 'sekolah', 'totalTerbayar'));
        return $pdf->stream("Tagihan-{$tagihan->nomor_tagihan}.pdf");
    }

    public function destroy(Tagihan $tagihan)
    {
        if ($tagihan->pembayaran()->where('status', 'berhasil')->exists()) {
            return back()->with('error', 'Tagihan tidak dapat dihapus karena sudah memiliki riwayat pembayaran berhasil.');
        }

        $tagihan->delete();

        return redirect()->route(auth()->user()->role . '.tagihan.index')
            ->with('sukses', 'Data tagihan berhasil dihapus.');
    }
}