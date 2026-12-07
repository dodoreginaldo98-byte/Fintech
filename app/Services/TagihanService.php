<?php

namespace App\Services;

use App\Models\JenisBiaya;
use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TagihanService
{
    /**
     * Generate tagihan massal untuk seluruh siswa aktif di kelas tertentu.
     * Melewati siswa yang sudah memiliki tagihan pada jenis_biaya_id dan periode yang sama.
     *
     * @return array{berhasil: int, dilewati: int}
     */
    public function generateMassal(array $data): array
    {
        $jenisBiaya = JenisBiaya::findOrFail($data['jenis_biaya_id']);

        $querySiswa = Siswa::where('status', 'aktif');
        if (!empty($data['kelas_id'])) {
            $querySiswa->where('kelas_id', $data['kelas_id']);
        }
        $daftarSiswa = $querySiswa->get();

        $berhasil = 0;
        $dilewati = 0;

        DB::transaction(function () use ($daftarSiswa, $jenisBiaya, $data, &$berhasil, &$dilewati) {
            foreach ($daftarSiswa as $siswa) {
                // Cek apakah tagihan untuk siswa + jenis biaya + periode sudah ada
                $sudahAda = Tagihan::where('siswa_id', $siswa->id)
                    ->where('jenis_biaya_id', $jenisBiaya->id)
                    ->where('periode', $data['periode'])
                    ->exists();

                if ($sudahAda) {
                    $dilewati++;
                    continue;
                }

                $nomorTagihan = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                Tagihan::create([
                    'nomor_tagihan'   => $nomorTagihan,
                    'siswa_id'        => $siswa->id,
                    'jenis_biaya_id'  => $jenisBiaya->id,
                    'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                    'periode'         => $data['periode'],
                    'jumlah'          => $jenisBiaya->nominal,
                    'jatuh_tempo'     => $data['jatuh_tempo'],
                    'status'          => 'belum_bayar',
                ]);

                $berhasil++;
            }
        });

        return [
            'berhasil' => $berhasil,
            'dilewati' => $dilewati,
        ];
    }
}