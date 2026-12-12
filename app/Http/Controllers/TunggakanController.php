<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\PengaturanSekolah;
use App\Models\Siswa;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TunggakanController extends Controller
{
    public function index(Request $request)
    {
        $cari    = $request->query('cari');
        $kelasId = $request->query('kelas_id');

        // Ambil siswa yang memiliki minimal 1 tagihan menunggak (lewat jatuh tempo & belum lunas)
        $siswaMenunggak = Siswa::with(['kelas', 'orangTua', 'tagihan' => function ($q) {
                $q->menunggak()
                  ->with('jenisBiaya')
                  ->withSum(['pembayaran as total_terbayar' => function ($sub) {
                      $sub->where('status', 'berhasil');
                  }], 'jumlah_bayar')
                  ->orderBy('jatuh_tempo');
            }])
            ->whereHas('tagihan', fn ($q) => $q->menunggak())
            ->when($cari, function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('nis', 'like', "%{$cari}%");
                });
            })
            ->when($kelasId, fn ($q) => $q->where('kelas_id', $kelasId))
            ->paginate(15)
            ->withQueryString();

        // Hitung total tunggakan & umur tunggakan tertua per siswa
        $siswaMenunggak->getCollection()->transform(function ($siswa) {
            $totalTunggakan = 0;
            $tagihanTertua  = $siswa->tagihan->first();

            foreach ($siswa->tagihan as $t) {
                $terbayar = $t->total_terbayar ?? 0;
                $totalTunggakan += max(0, $t->jumlah - $terbayar);
            }

            $siswa->total_tunggakan = $totalTunggakan;
            $siswa->umur_hari = $tagihanTertua
                ? (int) Carbon::parse($tagihanTertua->jatuh_tempo)->diffInDays(now())
                : 0;

            return $siswa;
        });

        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $sekolah     = PengaturanSekolah::first();

        return view('keuangan.tunggakan.index', compact('siswaMenunggak', 'daftarKelas', 'sekolah', 'cari', 'kelasId'));
    }

    public function kirimPengingatWa(Siswa $siswa, WhatsAppService $waService)
    {
        $siswa->load('kelas');

        // Ambil nomor WA dari kolom yang tersedia pada data siswa
        $nomorHp = $siswa->no_hp_ortu
            ?? $siswa->no_hp_wali
            ?? $siswa->telepon_ortu
            ?? $siswa->no_hp
            ?? null;

        if (empty($nomorHp)) {
            return back()->with('error', "Nomor WhatsApp orang tua untuk siswa {$siswa->nama} belum diisi. Silakan lengkapi di menu Data Siswa.");
        }

        // Ambil tagihan menunggak beserta total yang sudah dibayar (jika dicicil)
        $tagihanMenunggak = $siswa->tagihan()
            ->menunggak()
            ->with('jenisBiaya')
            ->withSum(['pembayaran as total_terbayar' => function ($sub) {
                $sub->where('status', 'berhasil');
            }], 'jumlah_bayar')
            ->orderBy('jatuh_tempo')
            ->get();

        if ($tagihanMenunggak->isEmpty()) {
            return back()->with('error', 'Siswa ini tidak memiliki tagihan yang menunggak.');
        }

        $totalTunggakan = 0;
        foreach ($tagihanMenunggak as $t) {
            $sisa = max(0, $t->jumlah - ($t->total_terbayar ?? 0));
            $t->jumlah = $sisa;
            $totalTunggakan += $sisa;
        }

        $pesan = $waService->buatPesanPengingat($siswa, $tagihanMenunggak->all(), $totalTunggakan);
        $hasil = $waService->kirimPengingat($nomorHp, $pesan);

        if ($hasil['mode'] === 'link') {
            return redirect()->away($hasil['redirect']);
        }

        return back()->with('sukses', $hasil['pesan']);
    }
}