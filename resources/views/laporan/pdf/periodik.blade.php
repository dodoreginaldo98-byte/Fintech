<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Periodik</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        .kop { border-bottom: 2px solid #0b2e33; padding-bottom: 8px; margin-bottom: 15px; }
        .kop h2 { margin: 0; color: #0b2e33; }
        .kop p { margin: 2px 0; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #eef7f6; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>{{ $sekolah->nama_sekolah ?? 'SMP IT SPPEDIA NUSANTARA' }}</h2>
        <p>{{ $sekolah->alamat ?? 'Jl. Pendidikan No. 123, Indonesia' }} | Telp: {{ $sekolah->telepon ?? '-' }}</p>
    </div>

    <h3 style="text-align: center; text-transform: uppercase;">LAPORAN KEUANGAN ({{ $mode }})</h3>

    @if($mode === 'tunggakan')
        <table>
            <thead>
                <tr>
                    <th width="35">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th class="text-right">Total Tunggakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapTunggakan as $idx => $s)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                    <td class="text-right">{{ format_rupiah($s->total_tunggakan) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pos Anggaran</th>
                    <th>Tipe</th>
                    <th class="text-right">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapPos as $row)
                <tr>
                    <td>{{ $row->kode }}</td>
                    <td>{{ $row->nama }}</td>
                    <td style="text-transform: uppercase;">{{ $row->tipe }}</td>
                    <td class="text-right">{{ format_rupiah($row->total) }}</td>
                </tr>
                @endforeach
                <tr>
                    <th colspan="3" class="text-right">TOTAL PEMASUKAN</th>
                    <th class="text-right">{{ format_rupiah($totalMasuk) }}</th>
                </tr>
                <tr>
                    <th colspan="3" class="text-right">TOTAL PENGELUARAN</th>
                    <th class="text-right">{{ format_rupiah($totalKeluar) }}</th>
                </tr>
            </tbody>
        </table>
    @endif
</body>
</html>