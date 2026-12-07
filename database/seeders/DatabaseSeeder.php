<?php

namespace Database\Seeders;

use App\Models\JenisBiaya;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo Utama
        $akunDemo = [
            [
                'name' => 'Administrator SPPedia',
                'email' => 'admin@sppedia.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'no_hp' => '081234567890',
                'aktif' => true,
            ],
            [
                'name' => 'Siti Aminah, S.E. (Bendahara)',
                'email' => 'bendahara@sppedia.test',
                'password' => Hash::make('password'),
                'role' => 'bendahara',
                'no_hp' => '081234567891',
                'aktif' => true,
            ],
            [
                'name' => 'Budi Santoso (Orang Tua)',
                'email' => 'orangtua@sppedia.test',
                'password' => Hash::make('password'),
                'role' => 'orangtua',
                'no_hp' => '081234567892',
                'aktif' => true,
            ],
            [
                'name' => 'Ratna Dewi (Orang Tua)',
                'email' => 'ratna@sppedia.test',
                'password' => Hash::make('password'),
                'role' => 'orangtua',
                'no_hp' => '081234567893',
                'aktif' => true,
            ],
        ];

        foreach ($akunDemo as $akun) {
            User::updateOrCreate(['email' => $akun['email']], $akun);
        }

        $ortuUtama = User::where('email', 'orangtua@sppedia.test')->first();
        $ortuKedua = User::where('email', 'ratna@sppedia.test')->first();

        // 2. Tahun Ajaran Aktif
        TahunAjaran::updateOrCreate(
            ['nama' => '2026/2027'],
            [
                'tanggal_mulai'   => '2026-07-13',
                'tanggal_selesai' => '2027-06-25',
                'aktif'           => true,
            ]
        );

        // 3. 6 Kelas
        $daftarKelas = [
            ['nama_kelas' => 'VII-A', 'tingkat' => 'VII'],
            ['nama_kelas' => 'VII-B', 'tingkat' => 'VII'],
            ['nama_kelas' => 'VIII-A', 'tingkat' => 'VIII'],
            ['nama_kelas' => 'VIII-B', 'tingkat' => 'VIII'],
            ['nama_kelas' => 'IX-A', 'tingkat' => 'IX'],
            ['nama_kelas' => 'IX-B', 'tingkat' => 'IX'],
        ];

        $kelasIds = [];
        foreach ($daftarKelas as $k) {
            $kelas = Kelas::updateOrCreate(['nama_kelas' => $k['nama_kelas']], $k);
            $kelasIds[] = $kelas->id;
        }

        // 4. 4 Jenis Biaya
        $daftarBiaya = [
            ['nama' => 'SPP Bulanan', 'nominal' => 300000, 'tipe' => 'bulanan', 'aktif' => true],
            ['nama' => 'Uang Gedung', 'nominal' => 2500000, 'tipe' => 'sekali', 'aktif' => true],
            ['nama' => 'Biaya Kegiatan Tahunan', 'nominal' => 600000, 'tipe' => 'tahunan', 'aktif' => true],
            ['nama' => 'Seragam & Atribut', 'nominal' => 850000, 'tipe' => 'sekali', 'aktif' => true],
        ];

        foreach ($daftarBiaya as $biaya) {
            JenisBiaya::updateOrCreate(['nama' => $biaya['nama']], $biaya);
        }

        // 5. 60 Siswa Realistis (10 siswa per kelas)
        $namaDepanL = ['Ahmad', 'Rizky', 'Fajar', 'Dimas', 'Bagas', 'Farhan', 'Ilham', 'Aditya', 'Galih', 'Rafi', 'Naufal', 'Bayu', 'Yoga', 'Arif', 'Hendra'];
        $namaDepanP = ['Aisyah', 'Nabila', 'Putri', 'Salsa', 'Zahra', 'Anisa', 'Rina', 'Intan', 'Citra', 'Dina', 'Fitri', 'Maya', 'Nadia', 'Tari', 'Wulan'];
        $namaBelakang = ['Pratama', 'Saputra', 'Ramadhan', 'Hidayat', 'Kusuma', 'Wijaya', 'Nugroho', 'Santoso', 'Permana', 'Setiawan', 'Lestari', 'Rahmawati', 'Safitri', 'Utami', 'Anggraini'];

        $counter = 1;
        foreach ($kelasIds as $idxKelas => $kelasId) {
            for ($i = 1; $i <= 10; $i++) {
                $isLaki = ($counter % 2 === 1);
                $depan = $isLaki
                    ? $namaDepanL[($counter + $idxKelas) % count($namaDepanL)]
                    : $namaDepanP[($counter + $idxKelas) % count($namaDepanP)];
                $belakang = $namaBelakang[($counter * 3 + $i) % count($namaBelakang)];

                // Hubungkan 2 siswa pertama ke akun Budi Santoso & 2 siswa berikutnya ke Ratna Dewi
                $orangTuaId = null;
                if ($counter <= 2) {
                    $orangTuaId = $ortuUtama->id;
                } elseif ($counter <= 4) {
                    $orangTuaId = $ortuKedua->id;
                }

                Siswa::updateOrCreate(
                    ['nis' => '2026' . str_pad($counter, 4, '0', STR_PAD_LEFT)],
                    [
                        'nama'          => $depan . ' ' . $belakang,
                        'jenis_kelamin' => $isLaki ? 'L' : 'P',
                        'kelas_id'      => $kelasId,
                        'orang_tua_id'  => $orangTuaId,
                        'no_hp'         => '0813' . str_pad(10000000 + $counter, 8, '0', STR_PAD_LEFT),
                        'tanggal_masuk' => '2026-07-13',
                        'status'        => 'aktif',
                    ]
                );

                $counter++;
            }
        }
    }
}