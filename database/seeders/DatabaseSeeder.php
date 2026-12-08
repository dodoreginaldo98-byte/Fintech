<?php

namespace Database\Seeders;

use App\Models\Anggaran;
use App\Models\JenisBiaya;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\PengaturanSekolah;
use App\Models\PosAnggaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Helper otomatis: cocokkan dengan kolom asli tabel di MySQL + isi nilai default untuk kolom wajib yang belum disebut
        $siapkanData = function (string $tabel, array $kandidat): array {
            $hasil = [];
            $columns = Schema::getColumns($tabel);

            foreach ($columns as $col) {
                $nama = $col['name'];
                if (in_array($nama, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                    continue;
                }

                if (array_key_exists($nama, $kandidat)) {
                    $hasil[$nama] = $kandidat[$nama];
                } elseif (!$col['nullable'] && $col['default'] === null) {
                    // Isi aman jika ada kolom NOT NULL lain yang belum terdaftar
                    $type = strtolower($col['type_name']);
                    if (str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float')) {
                        $hasil[$nama] = 0;
                    } elseif (str_contains($type, 'date')) {
                        $hasil[$nama] = now()->format('Y-m-d');
                    } else {
                        $hasil[$nama] = 'AUTO-' . strtoupper(Str::random(6));
                    }
                }
            }

            return $hasil;
        };

        // 1. Profil Sekolah
        PengaturanSekolah::firstOrCreate(
            ['nama_sekolah' => 'SMP IT SPPedia Nusantara'],
            $siapkanData('pengaturan_sekolah', [
                'alamat'         => 'Jl. Pendidikan Raya No. 10, Baringin, Sumatera Barat',
                'telepon'        => '(0752) 555-0199',
                'email'          => 'info@sppedia.test',
                'kepala_sekolah' => 'Drs. H. Ahmad Fauzi, M.Pd.',
            ])
        );

        // 2. Akun Admin & Bendahara
        User::updateOrCreate(
            ['email' => 'admin@sppedia.test'],
            [
                'name'     => 'Administrator SPPedia',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        $bendahara = User::updateOrCreate(
            ['email' => 'bendahara@sppedia.test'],
            [
                'name'     => 'Siti Aminah (Bendahara)',
                'password' => Hash::make('password'),
                'role'     => 'bendahara',
            ]
        );

        // 3. Tahun Ajaran Aktif
        $taAktif = TahunAjaran::firstOrCreate(
            ['nama' => '2026/2027'],
            $siapkanData('tahun_ajaran', [
                'tanggal_mulai'   => '2026-07-01',
                'tanggal_selesai' => '2027-06-30',
                'aktif'           => true,
            ])
        );

        // 4. 6 Kelas
        $kelasList = collect([
            ['nama_kelas' => 'VII-A',  'tingkat' => '7'],
            ['nama_kelas' => 'VII-B',  'tingkat' => '7'],
            ['nama_kelas' => 'VIII-A', 'tingkat' => '8'],
            ['nama_kelas' => 'VIII-B', 'tingkat' => '8'],
            ['nama_kelas' => 'IX-A',   'tingkat' => '9'],
            ['nama_kelas' => 'IX-B',   'tingkat' => '9'],
        ])->map(fn ($k) => Kelas::firstOrCreate(
            ['nama_kelas' => $k['nama_kelas']],
            $siapkanData('kelas', $k)
        ));

        // 5. Jenis Biaya
        $sppBulanan = JenisBiaya::firstOrCreate(
            ['nama' => 'SPP Bulanan'],
            $siapkanData('jenis_biaya', [
                'nominal'   => 350000,
                'periode'   => 'bulanan',
                'frekuensi' => 'bulanan',
                'tipe'      => 'bulanan',
                'aktif'     => true,
            ])
        );

        JenisBiaya::firstOrCreate(
            ['nama' => 'Uang Pengembangan Sarana'],
            $siapkanData('jenis_biaya', [
                'nominal'   => 1500000,
                'periode'   => 'tahunan',
                'frekuensi' => 'tahunan',
                'tipe'      => 'tahunan',
                'aktif'     => true,
            ])
        );

        // 6. Pos Anggaran
        $posSpp     = PosAnggaran::firstOrCreate(['kode' => 'IN-01'], $siapkanData('pos_anggaran', ['nama' => 'Penerimaan SPP & Biaya Siswa', 'tipe' => 'pemasukan']));
        $posBos     = PosAnggaran::firstOrCreate(['kode' => 'IN-02'], $siapkanData('pos_anggaran', ['nama' => 'Dana Bantuan Operasional (BOS)', 'tipe' => 'pemasukan']));
        $posGaji    = PosAnggaran::firstOrCreate(['kode' => 'OUT-01'], $siapkanData('pos_anggaran', ['nama' => 'Gaji & Honor Pendidik', 'tipe' => 'pengeluaran']));
        $posAtk     = PosAnggaran::firstOrCreate(['kode' => 'OUT-02'], $siapkanData('pos_anggaran', ['nama' => 'ATK & Operasional Kantor', 'tipe' => 'pengeluaran']));
        $posSarpras = PosAnggaran::firstOrCreate(['kode' => 'OUT-03'], $siapkanData('pos_anggaran', ['nama' => 'Sarana & Prasarana Laboratorium', 'tipe' => 'pengeluaran']));

        // 7. Rencana Anggaran (RAB)
        Anggaran::firstOrCreate(['tahun_ajaran_id' => $taAktif->id, 'pos_anggaran_id' => $posSpp->id], $siapkanData('anggaran', ['jumlah_anggaran' => 250000000]));
        Anggaran::firstOrCreate(['tahun_ajaran_id' => $taAktif->id, 'pos_anggaran_id' => $posBos->id], $siapkanData('anggaran', ['jumlah_anggaran' => 100000000]));
        Anggaran::firstOrCreate(['tahun_ajaran_id' => $taAktif->id, 'pos_anggaran_id' => $posGaji->id], $siapkanData('anggaran', ['jumlah_anggaran' => 150000000]));
        Anggaran::firstOrCreate(['tahun_ajaran_id' => $taAktif->id, 'pos_anggaran_id' => $posAtk->id], $siapkanData('anggaran', ['jumlah_anggaran' => 15000000]));
        Anggaran::firstOrCreate(['tahun_ajaran_id' => $taAktif->id, 'pos_anggaran_id' => $posSarpras->id], $siapkanData('anggaran', ['jumlah_anggaran' => 15000000]));

        // 8. 60 Data Siswa Lengkap
        $namaDepan = [
            'Ahmad', 'Nadia', 'Rizky', 'Aisyah', 'Muhammad', 'Salsabila', 'Aditya', 'Dimas', 'Putri', 'Fajar',
            'Zahra', 'Ilham', 'Nabila', 'Reza', 'Intan', 'Bayu', 'Citra', 'Daffa', 'Elisa', 'Farhan',
            'Gita', 'Hafiz', 'Indah', 'Jihan', 'Kevin', 'Laila', 'Maulana', 'Nisa', 'Oki', 'Putra',
        ];
        $namaBelakang = [
            'Santoso', 'Pratama', 'Humaira', 'Azzahra', 'Utami', 'Anggara', 'Saputra', 'Ramadhani', 'Wijaya', 'Permana',
            'Kusuma', 'Hidayat', 'Nugroho', 'Lestari', 'Fauzan', 'Sari', 'Hakim', 'Rahmawati', 'Kurniawan', 'Maharani',
        ];

        $siswaRecords = [];
        for ($i = 1; $i <= 60; $i++) {
            $nis      = '2026' . str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            $depan    = $namaDepan[($i - 1) % count($namaDepan)];
            $belakang = $namaBelakang[(int) (($i - 1) / 3) % count($namaBelakang)];
            $jk       = $i % 2 === 1 ? 'L' : 'P';
            $kelas    = $kelasList[($i - 1) % $kelasList->count()];

            $siswaRecords[] = Siswa::firstOrCreate(
                ['nis' => $nis],
                $siapkanData('siswa', [
                    'nama'          => "{$depan} {$belakang}",
                    'jenis_kelamin' => $jk,
                    'kelas_id'      => $kelas->id,
                    'user_id'       => null,
                    'nama_ortu'     => "Bapak/Ibu {$belakang}",
                    'no_hp_ortu'    => '0812' . str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT),
                    'tanggal_masuk' => '2026-07-13',
                    'status'        => 'aktif',
                ])
            );
        }

        // 9. Tagihan & Pembayaran 4 Bulan Terakhir untuk 60 Siswa
        for ($m = 3; $m >= 0; $m--) {
            $tgl = now()->subMonths($m);

            foreach ($siswaRecords as $idx => $siswa) {
                $lunas       = ($m >= 2) || ($m === 1 && $idx < 45) || ($m === 0 && $idx < 35);
                $kodeTagihan = 'INV-' . $tgl->format('Ym') . '-' . $siswa->nis;
                $jatuhTempo  = $tgl->copy()->day(10)->format('Y-m-d');

              $kunciTagihan = [
                    'siswa_id'       => $siswa->id,
                    'jenis_biaya_id' => $sppBulanan->id,
                    'jatuh_tempo'    => $jatuhTempo,
                ];

                $tagihan = Tagihan::firstOrCreate(
                    $kunciTagihan,
                    $siapkanData('tagihan', array_merge($kunciTagihan, [
                        'nomor_tagihan'   => $kodeTagihan,
                        'kode'            => $kodeTagihan,
                        'kode_tagihan'    => $kodeTagihan,
                        'tahun_ajaran_id' => $taAktif->id,
                        'periode'         => $tgl->format('Y-m'),
                        'jumlah'          => 350000,
                        'status'          => $lunas ? 'lunas' : 'belum_lunas',
                        'keterangan'      => 'Tagihan SPP Bulan ' . $tgl->translatedFormat('F Y'),
                    ]))
                );

                if ($lunas && $tagihan->wasRecentlyCreated) {
                    $kodeBayar = 'PAY-' . $tgl->format('Ymd') . '-' . strtoupper(Str::random(5));

                    $bayar = Pembayaran::create($siapkanData('pembayaran', [
                        'nomor_pembayaran'  => $kodeBayar,
                        'kode'              => $kodeBayar,
                        'kode_pembayaran'   => $kodeBayar,
                        'tagihan_id'        => $tagihan->id,
                        'tanggal_bayar'     => $tgl->copy()->day(8)->format('Y-m-d'),
                        'jumlah_bayar'      => 350000,
                        'metode'            => $idx % 2 === 0 ? 'tunai' : 'transfer',
                        'status'            => 'berhasil',
                        'diverifikasi_oleh' => $bendahara->id,
                        'diverifikasi_pada' => $tgl->copy()->day(8),
                    ]));

                    $kodeTrx = 'TRX-' . $tgl->format('Ymd') . '-' . strtoupper(Str::random(5));

                    TransaksiKeuangan::create($siapkanData('transaksi_keuangan', [
                        'nomor_transaksi' => $kodeTrx,
                        'kode'            => $kodeTrx,
                        'kode_transaksi'  => $kodeTrx,
                        'tanggal'         => $tgl->copy()->day(8)->format('Y-m-d'),
                        'jenis'           => 'pemasukan',
                        'pos_anggaran_id' => $posSpp->id,
                        'tahun_ajaran_id' => $taAktif->id,
                        'pembayaran_id'   => $bayar->id,
                        'jumlah'          => 350000,
                        'keterangan'      => "Pembayaran SPP {$siswa->nama}",
                        'dibuat_oleh'     => $bendahara->id,
                    ]));
                }
            }
        }

        // 10. Transaksi Kas Masuk & Keluar Tambahan
        $trxTambahan = [
            [
                'kode'            => 'TRX-DEMO-BOS01',
                'tanggal'         => now()->subMonths(2)->format('Y-m-d'),
                'jenis'           => 'pemasukan',
                'pos_anggaran_id' => $posBos->id,
                'jumlah'          => 50000000,
                'keterangan'      => 'Pencairan Dana BOS Tahap I',
            ],
            [
                'kode'            => 'TRX-DEMO-GAJI1',
                'tanggal'         => now()->subMonth()->format('Y-m-d'),
                'jenis'           => 'pengeluaran',
                'pos_anggaran_id' => $posGaji->id,
                'jumlah'          => 45000000,
                'keterangan'      => 'Pembayaran Gaji & Honor Guru Bulanan',
            ],
            [
                'kode'            => 'TRX-DEMO-LAB01',
                'tanggal'         => now()->format('Y-m-d'),
                'jenis'           => 'pengeluaran',
                'pos_anggaran_id' => $posSarpras->id,
                'jumlah'          => 14000000,
                'keterangan'      => 'Pengadaan Perangkat & Meja Kursi Laboratorium Komputer',
            ],
        ];

        foreach ($trxTambahan as $trx) {
            $exists = DB::table('transaksi_keuangan')
                ->where('keterangan', $trx['keterangan'])
                ->exists();

            if (!$exists) {
                TransaksiKeuangan::create($siapkanData('transaksi_keuangan', [
                    'nomor_transaksi' => $trx['kode'],
                    'kode'            => $trx['kode'],
                    'kode_transaksi'  => $trx['kode'],
                    'tanggal'         => $trx['tanggal'],
                    'jenis'           => $trx['jenis'],
                    'pos_anggaran_id' => $trx['pos_anggaran_id'],
                    'tahun_ajaran_id' => $taAktif->id,
                    'jumlah'          => $trx['jumlah'],
                    'keterangan'      => $trx['keterangan'],
                    'dibuat_oleh'     => $bendahara->id,
                ]));
            }
        }
    }
}