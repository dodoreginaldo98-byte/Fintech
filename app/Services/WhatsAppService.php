<?php

namespace App\Services;

use App\Models\PengaturanSekolah;
use App\Models\Siswa;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    /**
     * Format nomor HP Indonesia ke standar 628xxx
     */
    public function formatNomor(string $nomor): string
    {
        $bersih = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($bersih, '0')) {
            return '62' . substr($bersih, 1);
        }

        if (str_starts_with($bersih, '8')) {
            return '62' . $bersih;
        }

        return $bersih;
    }

    /**
     * Susun teks pesan pengingat tunggakan + rekomendasi login Portal Orang Tua
     */
    public function buatPesanPengingat(Siswa $siswa, array $daftarTagihan, float $totalTunggakan): string
    {
        $sekolah   = PengaturanSekolah::first();
        $namaSekolah = $sekolah->nama_sekolah ?? 'SMP IT SPPedia Nusantara';
        $namaOrtu  = $siswa->nama_ortu ?? 'Bapak/Ibu Wali Murid';
        $portalUrl = url('/login');

        $rincianBaris = '';
        foreach ($daftarTagihan as $t) {
            $periode = $t->periode ?? '-';
            $namaBiaya = $t->jenisBiaya->nama ?? 'SPP Bulanan';
            $nominal = number_format($t->jumlah, 0, ',', '.');
            $rincianBaris .= "• {$namaBiaya} ({$periode}): Rp {$nominal}\n";
        }

        $totalFormat = number_format($totalTunggakan, 0, ',', '.');

        return "Assalamu'alaikum Wr. Wb.\n"
             . "Yth. *{$namaOrtu}*,\n\n"
             . "Berikut kami sampaikan pengingat tagihan administrasi sekolah ananda:\n"
             . "• *Nama Siswa:* {$siswa->nama}\n"
             . "• *NIS:* {$siswa->nis}\n"
             . "• *Kelas:* " . ($siswa->kelas->nama_kelas ?? '-') . "\n\n"
             . "*Rincian Tagihan Belum Lunas:*\n"
             . "{$rincianBaris}\n"
             . "*Total Tunggakan: Rp {$totalFormat}*\n\n"
             . "Untuk melihat rincian tagihan, mengunggah bukti transfer pembayaran, serta mengunduh kwitansi resmi secara mandiri, silakan masuk ke *Portal Orang Tua {$namaSekolah}* melalui tautan berikut:\n"
             . "👉 {$portalUrl}\n\n"
             . "Terima kasih atas perhatian dan kerja sama Bapak/Ibu.\n"
             . "_Pesan otomatis dari Sistem Keuangan {$namaSekolah}_";
    }

    /**
     * Kirim pesan via Fonnte API (jika FONNTE_TOKEN tersedia) atau kembalikan URL wa.me
     */
    public function kirimPengingat(string $nomorTujuan, string $pesan): array
    {
        $target = $this->formatNomor($nomorTujuan);
        $token  = env('FONNTE_TOKEN');

        if (!empty($token)) {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target'      => $target,
                'message'     => $pesan,
                'countryCode' => '62',
            ]);

            if ($response->successful() && ($response->json('status') === true)) {
                return [
                    'sukses' => true,
                    'mode'   => 'api',
                    'pesan'  => 'Pesan pengingat berhasil dikirim langsung ke WhatsApp orang tua.',
                ];
            }
        }

        // Fallback jika belum menggunakan token Fonnte: buka WhatsApp Web / Aplikasi WA dengan pesan siap kirim
        $waUrl = 'https://wa.me/' . $target . '?text=' . urlencode($pesan);

        return [
            'sukses'   => true,
            'mode'     => 'link',
            'redirect' => $waUrl,
            'pesan'    => 'Membuka WhatsApp dengan draf pengingat siap kirim.',
        ];
    }
}