<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\TransaksiKeuangan;
use Carbon\Carbon;

class InsightService
{
    public function __construct(protected RealisasiAnggaranService $realisasiService) {}

    /**
     * Mengumpulkan seluruh kartu insight keuangan untuk ditampilkan di halaman Insight.
     */
    public function kumpulkanSemuaInsight(): array
    {
        $tahunAjaran = TahunAjaran::aktif()->first() ?? TahunAjaran::latest()->first();

        $daftarInsight = [];

        $daftarInsight[] = $this->insightProyeksiPemasukan();
        $daftarInsight[] = $this->insightTrenTunggakan();
        $daftarInsight[] = $this->insightKelasTunggakanTertinggi();

        if ($tahunAjaran) {
            $daftarInsight = array_merge(
                $daftarInsight,
                $this->insightSerapanTinggi($tahunAjaran),
                $this->insightPrediksiOverbudget($tahunAjaran)
            );
        }

        return [
            'tahun_ajaran' => $tahunAjaran,
            'insights'     => $daftarInsight,
        ];
    }

    /**
     * Aturan 1: Proyeksi pemasukan bulan depan dari tagihan yang akan jatuh tempo
     * dikalikan rata-rata tingkat pelunasan (collection rate) 3 bulan terakhir.
     */
    public function insightProyeksiPemasukan(): array
    {
        $bulanDepan = now()->addMonth();

        // Total tagihan yang jatuh tempo di bulan depan dan belum lunas
        $tagihanBulanDepan = Tagihan::whereMonth('jatuh_tempo', $bulanDepan->month)
            ->whereYear('jatuh_tempo', $bulanDepan->year)
            ->where('status', '!=', 'lunas')
            ->withSum(['pembayaran as total_terbayar' => fn ($q) => $q->where('status', 'berhasil')], 'jumlah_bayar')
            ->get();

        $potensiTagihan = $tagihanBulanDepan->sum(fn ($t) => max(0, $t->jumlah - ($t->total_terbayar ?? 0)));

        // Hitung rata-rata tingkat pelunasan tagihan 3 bulan terakhir
        $mulai3Bulan = now()->subMonths(3)->startOfMonth();
        $akhirBulanIni = now()->endOfMonth();

        $totalTagihan3Bulan = Tagihan::whereBetween('jatuh_tempo', [$mulai3Bulan, $akhirBulanIni])->sum('jumlah');
        $totalLunas3Bulan   = Tagihan::whereBetween('jatuh_tempo', [$mulai3Bulan, $akhirBulanIni])
            ->where('status', 'lunas')
            ->sum('jumlah');

        $tingkatPelunasan = $totalTagihan3Bulan > 0
            ? round(($totalLunas3Bulan / $totalTagihan3Bulan) * 100, 1)
            : 80.0; // Default asumsi 80% jika belum ada histori 3 bulan

        $proyeksiMasuk = $potensiTagihan * ($tingkatPelunasan / 100);

        return [
            'kategori'    => 'Proyeksi Arus Kas Masuk',
            'judul'       => 'Estimasi Pemasukan Bulan ' . $bulanDepan->translatedFormat('F Y'),
            'nilai_utama' => format_rupiah($proyeksiMasuk),
            'status'      => 'info',
            'ikon'        => 'fa-solid fa-chart-line',
            'deskripsi'   => "Terdapat tagihan jatuh tempo bulan depan sebesar " . format_rupiah($potensiTagihan) . ". Dengan tingkat pelunasan historis sebesar {$tingkatPelunasan}%, sekolah diproyeksikan menerima sekitar " . format_rupiah($proyeksiMasuk) . ".",
            'rekomendasi' => $potensiTagihan > 0
                ? 'Kirim pengingat tagihan H-5 sebelum tanggal jatuh tempo agar tingkat pelunasan meningkat.'
                : 'Belum ada tagihan yang di-generate untuk periode bulan depan. Segera lakukan generate tagihan bulanan.',
        ];
    }

    /**
     * Aturan 2: Pos anggaran dengan serapan > 90% atau > 100%.
     */
    public function insightSerapanTinggi(TahunAjaran $tahunAjaran): array
    {
        $hasil = $this->realisasiService->hitungRealisasiPerTahunAjaran($tahunAjaran->id);
        $posKritis = $hasil['items']
            ->where('tipe', 'pengeluaran')
            ->filter(fn ($item) => $item->persen >= 90);

        $cards = [];

        foreach ($posKritis as $pos) {
            $over = $pos->persen > 100;
            $cards[] = [
                'kategori'    => $over ? 'Peringatan Melebihi Anggaran' : 'Peringatan Serapan Tinggi',
                'judul'       => "Pos {$pos->nama_pos} ({$pos->kode})",
                'nilai_utama' => "Serapan {$pos->persen}%",
                'status'      => $over ? 'danger' : 'warning',
                'ikon'        => 'fa-solid fa-triangle-exclamation',
                'deskripsi'   => "Realisasi belanja telah mencapai " . format_rupiah($pos->realisasi) . " dari pagu anggaran " . format_rupiah($pos->anggaran) . ".",
                'rekomendasi' => $over
                    ? "Pos {$pos->nama_pos} sudah {$pos->persen}% dari anggaran. Pertimbangkan revisi anggaran atau tunda pembelian non-prioritas."
                    : "Sisa anggaran pada pos {$pos->nama_pos} tinggal " . format_rupiah($pos->sisa) . ". Perketat persetujuan pengeluaran pada pos ini.",
            ];
        }

        return $cards;
    }

    /**
     * Aturan 3: Prediksi pos yang akan melebihi anggaran (laju belanja rata-rata per bulan
     * dibandingkan dengan sisa bulan dalam tahun ajaran aktif).
     */
    public function insightPrediksiOverbudget(TahunAjaran $tahunAjaran): array
    {
        $hasil = $this->realisasiService->hitungRealisasiPerTahunAjaran($tahunAjaran->id);
        $mulai = Carbon::parse($tahunAjaran->tanggal_mulai);
        $selesai = Carbon::parse($tahunAjaran->tanggal_selesai);

        $bulanBerjalan = max(1, (int) $mulai->diffInMonths(now()) + 1);
        $sisaBulan     = max(0, (int) now()->diffInMonths($selesai));

        if ($sisaBulan === 0) {
            return [];
        }

        $cards = [];

        foreach ($hasil['items']->where('tipe', 'pengeluaran') as $pos) {
            // Lewati yang sudah > 100% karena sudah ditangkap oleh aturan serapan tinggi
            if ($pos->persen > 100 || $pos->realisasi <= 0) {
                continue;
            }

            $lajuPerBulan      = $pos->realisasi / $bulanBerjalan;
            $proyeksiAkhirTahun = $pos->realisasi + ($lajuPerBulan * $sisaBulan);

            if ($proyeksiAkhirTahun > $pos->anggaran && $pos->anggaran > 0) {
                $persenProyeksi = round(($proyeksiAkhirTahun / $pos->anggaran) * 100, 1);
                $cards[] = [
                    'kategori'    => 'Prediksi Laju Belanja (Run-Rate)',
                    'judul'       => "Potensi Overbudget: {$pos->nama_pos}",
                    'nilai_utama' => "Proyeksi {$persenProyeksi}%",
                    'status'      => 'warning',
                    'ikon'        => 'fa-solid fa-gauge-high',
                    'deskripsi'   => "Dengan rata-rata pengeluaran " . format_rupiah($lajuPerBulan) . "/bulan selama {$bulanBerjalan} bulan terakhir dan sisa {$sisaBulan} bulan tahun ajaran, total belanja diprediksi mencapai " . format_rupiah($proyeksiAkhirTahun) . ".",
                    'rekomendasi' => "Batasi pengeluaran bulanan pos {$pos->nama_pos} maksimal " . format_rupiah(max(0, $pos->sisa / $sisaBulan)) . "/bulan agar tetap sesuai pagu.",
                ];
            }
        }

        return $cards;
    }

    /**
     * Aturan 4: Tren tunggakan 3 bulan terakhir (apakah nominal tunggakan baru naik atau turun).
     */
    public function insightTrenTunggakan(): array
    {
        $bulanLalu    = now()->subMonth();
        $duaBulanLalu = now()->subMonths(2);

        $tunggakanBulanLalu = Tagihan::where('status', '!=', 'lunas')
            ->whereMonth('jatuh_tempo', $bulanLalu->month)
            ->whereYear('jatuh_tempo', $bulanLalu->year)
            ->sum('jumlah');

        $tunggakan2BulanLalu = Tagihan::where('status', '!=', 'lunas')
            ->whereMonth('jatuh_tempo', $duaBulanLalu->month)
            ->whereYear('jatuh_tempo', $duaBulanLalu->year)
            ->sum('jumlah');

        $selisih = $tunggakanBulanLalu - $tunggakan2BulanLalu;
        $naik    = $selisih > 0;

        return [
            'kategori'    => 'Tren Kepatuhan Pembayaran',
            'judul'       => 'Perbandingan Tunggakan 2 Bulan Terakhir',
            'nilai_utama' => ($naik ? 'Naik ' : 'Turun ') . format_rupiah(abs($selisih)),
            'status'      => $naik ? 'danger' : 'success',
            'ikon'        => $naik ? 'fa-solid fa-arrow-trend-up' : 'fa-solid fa-arrow-trend-down',
            'deskripsi'   => "Tagihan belum lunas periode {$bulanLalu->translatedFormat('F Y')} tercatat sebesar " . format_rupiah($tunggakanBulanLalu) . " dibandingkan " . format_rupiah($tunggakan2BulanLalu) . " pada {$duaBulanLalu->translatedFormat('F Y')}.",
            'rekomendasi' => $naik
                ? 'Terjadi kenaikan tunggakan dibanding bulan sebelumnya. Evaluasi kendala pembayaran orang tua dan aktifkan pengingat rutin.'
                : 'Tren tunggakan membaik dibanding bulan sebelumnya. Pertahankan pola penagihan dan kemudahan pembayaran digital.',
        ];
    }

    /**
     * Aturan 5: Kelas dengan total tunggakan tertinggi.
     */
    public function insightKelasTunggakanTertinggi(): array
    {
        $kelasList = Kelas::with(['siswa.tagihan' => function ($q) {
            $q->menunggak()
              ->withSum(['pembayaran as total_terbayar' => fn ($sub) => $sub->where('status', 'berhasil')], 'jumlah_bayar');
        }])->get();

        $kelasTertinggi = null;
        $nominalTertinggi = 0;

        foreach ($kelasList as $kelas) {
            $totalKelas = 0;
            foreach ($kelas->siswa as $siswa) {
                foreach ($siswa->tagihan as $t) {
                    $totalKelas += max(0, $t->jumlah - ($t->total_terbayar ?? 0));
                }
            }

            if ($totalKelas > $nominalTertinggi) {
                $nominalTertinggi = $totalKelas;
                $kelasTertinggi   = $kelas;
            }
        }

        if (!$kelasTertinggi || $nominalTertinggi <= 0) {
            return [
                'kategori'    => 'Analisis Tunggakan per Kelas',
                'judul'       => 'Seluruh Kelas Bebas Tunggakan',
                'nilai_utama' => 'Rp 0',
                'status'      => 'success',
                'ikon'        => 'fa-solid fa-circle-check',
                'deskripsi'   => 'Saat ini tidak ditemukan tagihan melewati jatuh tempo di seluruh kelas.',
                'rekomendasi' => 'Pertahankan kedisiplinan administrasi pembayaran siswa.',
            ];
        }

        return [
            'kategori'    => 'Analisis Tunggakan per Kelas',
            'judul'       => "Kelas dengan Tunggakan Tertinggi: {$kelasTertinggi->nama_kelas}",
            'nilai_utama' => format_rupiah($nominalTertinggi),
            'status'      => 'danger',
            'ikon'        => 'fa-solid fa-school-circle-exclamation',
            'deskripsi'   => "Kelas {$kelasTertinggi->nama_kelas} (Tingkat {$kelasTertinggi->tingkat}) menyumbang tunggakan terbesar dengan total " . format_rupiah($nominalTertinggi) . ".",
            'rekomendasi' => "Koordinasikan dengan wali kelas {$kelasTertinggi->nama_kelas} untuk menindaklanjuti siswa yang menunggak.",
        ];
    }
}