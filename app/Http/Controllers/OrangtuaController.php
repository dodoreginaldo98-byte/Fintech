<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PengaturanSekolah;
use App\Models\Siswa;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrangtuaController extends Controller
{
    /**
     * Dashboard Orang Tua: menampilkan ringkasan tagihan & pembayaran anak
     */
    public function dashboard()
    {
        $daftarAnak = Siswa::with(['kelas', 'tagihan' => function ($q) {
            $q->with('jenisBiaya')
              ->withSum(['pembayaran as total_terbayar' => fn ($sub) => $sub->where('status', 'berhasil')], 'jumlah_bayar')
              ->orderBy('jatuh_tempo');
        }])
        ->where('user_id', auth()->id())
        ->get();

        $totalTagihanAktif = 0;
        $totalSudahDibayar = 0;
        $jumlahMenunggak   = 0;

        foreach ($daftarAnak as $anak) {
            foreach ($anak->tagihan as $t) {
                $terbayar = (float) ($t->total_terbayar ?? 0);
                $sisa     = max(0, (float) $t->jumlah - $terbayar);

                $totalSudahDibayar += $terbayar;
                $totalTagihanAktif += $sisa;

                if ($sisa > 0 && $t->jatuh_tempo < now()->startOfDay()) {
                    $jumlahMenunggak++;
                }
            }
        }

        return view('orangtua.dashboard', compact(
            'daftarAnak',
            'totalTagihanAktif',
            'totalSudahDibayar',
            'jumlahMenunggak'
        ));
    }

    /**
     * Halaman Daftar Tagihan Anak & Form Konfirmasi Transfer
     */
    public function tagihan()
    {
        $anakIds = Siswa::where('user_id', auth()->id())->pluck('id');

        $daftarTagihan = Tagihan::with(['siswa.kelas', 'jenisBiaya'])
            ->withSum(['pembayaran as total_terbayar' => fn ($q) => $q->where('status', 'berhasil')], 'jumlah_bayar')
            ->whereIn('siswa_id', $anakIds)
            ->orderByRaw("FIELD(status, 'belum_lunas', 'cicilan', 'lunas')")
            ->orderBy('jatuh_tempo')
            ->paginate(12);

        return view('orangtua.tagihan', compact('daftarTagihan'));
    }

    /**
     * Proses Upload Bukti Transfer oleh Orang Tua
     */
    public function bayarTransfer(Request $request, Tagihan $tagihan)
    {
        // Pastikan tagihan milik anak dari orang tua yang login
        abort_unless($tagihan->siswa->user_id === auth()->id(), 403);

        $terbayar = $tagihan->pembayaran()->where('status', 'berhasil')->sum('jumlah_bayar');
        $sisa     = max(0, $tagihan->jumlah - $terbayar);

        $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:1000', "max:{$sisa}"],
            'bukti_bayar'  => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'catatan'      => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah_bayar.required' => 'Nominal transfer wajib diisi.',
            'jumlah_bayar.max'      => 'Nominal melebihi sisa tagihan (' . format_rupiah($sisa) . ').',
            'bukti_bayar.required'  => 'Bukti transfer wajib diunggah.',
            'bukti_bayar.mimes'     => 'Format bukti transfer harus JPG, PNG, atau PDF.',
            'bukti_bayar.max'       => 'Ukuran file maksimal 2 MB.',
        ]);

        $path = $request->file('bukti_bayar')->store('bukti-pembayaran', 'public');

        Pembayaran::create([
            'kode_pembayaran' => 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
            'tagihan_id'      => $tagihan->id,
            'tanggal_bayar'   => now()->format('Y-m-d'),
            'jumlah_bayar'    => $request->jumlah_bayar,
            'metode'          => 'transfer',
            'status'          => 'menunggu_verifikasi',
            'bukti_bayar'     => $path,
            'catatan'         => $request->catatan ?? 'Konfirmasi transfer melalui Portal Orang Tua',
        ]);

        return back()->with('sukses', 'Bukti transfer berhasil dikirim dan sedang menunggu verifikasi bendahara.');
    }

    /**
     * Halaman Riwayat Pembayaran Orang Tua
     */
    public function riwayat()
    {
        $anakIds = Siswa::where('user_id', auth()->id())->pluck('id');

        $daftarPembayaran = Pembayaran::with(['tagihan.siswa', 'tagihan.jenisBiaya'])
            ->whereHas('tagihan', fn ($q) => $q->whereIn('siswa_id', $anakIds))
            ->latest('tanggal_bayar')
            ->latest('id')
            ->paginate(12);

        return view('orangtua.riwayat', compact('daftarPembayaran'));
    }

    /**
     * Cetak Kwitansi PDF untuk Pembayaran Terverifikasi
     */
    public function kwitansi(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->tagihan->siswa->user_id === auth()->id(), 403);

        if ($pembayaran->status !== 'berhasil') {
            return back()->with('error', 'Kwitansi hanya tersedia untuk pembayaran yang sudah diverifikasi.');
        }

        $pembayaran->load(['tagihan.siswa.kelas', 'tagihan.jenisBiaya', 'verifikator']);
        $sekolah = PengaturanSekolah::first();

        $pdf = Pdf::loadView('pembayaran.kwitansi-pdf', compact('pembayaran', 'sekolah'));
        return $pdf->stream("Kwitansi-{$pembayaran->kode_pembayaran}.pdf");
    }
}