<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\PosAnggaran;
use App\Models\Tagihan;
use App\Models\TransaksiKeuangan;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembayaranService
{
    /**
     * Mencatat pembayaran manual (tunai) oleh bendahara/admin yang langsung berstatus berhasil.
     */
    public function catatPembayaranTunai(array $data, int $userId): Pembayaran
    {
        return DB::transaction(function () use ($data, $userId) {
            $tagihan = Tagihan::with(['siswa', 'jenisBiaya'])->lockForUpdate()->findOrFail($data['tagihan_id']);

            $totalSudahBayar = $tagihan->pembayaran()->where('status', 'berhasil')->sum('jumlah_bayar');
            $sisaTagihan = $tagihan->jumlah - $totalSudahBayar;

            if ($sisaTagihan <= 0) {
                throw new Exception('Tagihan ini sudah lunas.');
            }

            if ($data['jumlah_bayar'] > $sisaTagihan) {
                throw new Exception('Jumlah bayar melebihi sisa tagihan (' . format_rupiah($sisaTagihan) . ').');
            }

            $pembayaran = Pembayaran::create([
                'kode_pembayaran'   => 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'tagihan_id'        => $tagihan->id,
                'jumlah_bayar'      => $data['jumlah_bayar'],
                'metode'            => 'tunai',
                'kode_referensi'    => $data['kode_referensi'] ?? null,
                'tanggal_bayar'     => $data['tanggal_bayar'],
                'status'            => 'berhasil',
                'diverifikasi_oleh' => $userId,
            ]);

            $this->sinkronkanTagihanDanTransaksi($pembayaran, $userId);

            return $pembayaran;
        });
    }

    /**
     * Memverifikasi pembayaran digital/pending menjadi berhasil atau gagal.
     */
    public function verifikasiPembayaran(Pembayaran $pembayaran, string $statusBaru, int $userId): Pembayaran
    {
        return DB::transaction(function () use ($pembayaran, $statusBaru, $userId) {
            $pembayaran = Pembayaran::lockForUpdate()->findOrFail($pembayaran->id);

            if ($pembayaran->status !== 'pending') {
                throw new Exception('Hanya pembayaran dengan status pending yang dapat diverifikasi.');
            }

            $pembayaran->update([
                'status'            => $statusBaru,
                'diverifikasi_oleh' => $userId,
            ]);

            if ($statusBaru === 'berhasil') {
                $this->sinkronkanTagihanDanTransaksi($pembayaran, $userId);
            }

            return $pembayaran;
        });
    }

    /**
     * Aturan Bisnis No. 1:
     * Saat pembayaran berhasil -> update status tagihan (sebagian/lunas)
     * dan buat otomatis transaksi_keuangan pemasukan.
     */
    public function sinkronkanTagihanDanTransaksi(Pembayaran $pembayaran, int $userId): void
    {
        $tagihan = Tagihan::with(['siswa', 'jenisBiaya'])->findOrFail($pembayaran->tagihan_id);

        // 1. Hitung ulang total pembayaran berhasil pada tagihan ini
        $totalBayar = $tagihan->pembayaran()
            ->where('status', 'berhasil')
            ->sum('jumlah_bayar');

        $statusTagihan = 'belum_bayar';
        if ($totalBayar >= $tagihan->jumlah) {
            $statusTagihan = 'lunas';
        } elseif ($totalBayar > 0) {
            $statusTagihan = 'sebagian';
        }

        $tagihan->update(['status' => $statusTagihan]);

        // 2. Pastikan pos anggaran penerimaan tersedia
        $posPenerimaan = PosAnggaran::firstOrCreate(
            ['kode' => 'IN-01'],
            [
                'nama' => 'Penerimaan SPP & Biaya Sekolah',
                'tipe' => 'pemasukan',
            ]
        );

        // 3. Cegah duplikasi transaksi keuangan jika fungsi terpanggil ulang
        $transaksiAda = TransaksiKeuangan::where('pembayaran_id', $pembayaran->id)->exists();
        if (!$transaksiAda) {
            TransaksiKeuangan::create([
                'kode'            => 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'tanggal'         => $pembayaran->tanggal_bayar->toDateString(),
                'jenis'           => 'pemasukan',
                'pos_anggaran_id' => $posPenerimaan->id,
                'tahun_ajaran_id' => $tagihan->tahun_ajaran_id,
                'jumlah'          => $pembayaran->jumlah_bayar,
                'keterangan'      => "Pembayaran {$tagihan->jenisBiaya->nama} ({$tagihan->periode}) - {$tagihan->siswa->nama} ({$pembayaran->kode_pembayaran})",
                'pembayaran_id'   => $pembayaran->id,
                'dibuat_oleh'     => $userId,
            ]);
        }
    }
}