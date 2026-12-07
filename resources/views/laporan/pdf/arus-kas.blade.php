<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas</title>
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

    <h3 style="text-align: center; margin-bottom: 4px;">LAPORAN ARUS KAS SEKOLAH</h3>
    <p style="text-align: center; margin-top: 0;">Periode: {{ format_tanggal($tanggalMulai) }} s.d. {{ format_tanggal($tanggalAkhir) }}</p>

    <table>
        <thead>
            <tr>
                <th width="75">Tanggal</th>
                <th width="110">Kode</th>
                <th width="140">Pos Anggaran</th>
                <th>Keterangan</th>
                <th width="105" class="text-right">Pemasukan</th>
                <th width="105" class="text-right">Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $row)
            <tr>
                <td>{{ format_tanggal($row->tanggal) }}</td>
                <td>{{ $row->kode }}</td>
                <td>{{ $row->posAnggaran->nama ?? '-' }}</td>
                <td>{{ $row->keterangan }}</td>
                <td class="text-right">{{ $row->jenis === 'pemasukan' ? format_rupiah($row->jumlah) : '-' }}</td>
                <td class="text-right">{{ $row->jenis === 'pengeluaran' ? format_rupiah($row->jumlah) : '-' }}</td>
            </tr>
            @endforeach
            <tr>
                <th colspan="4" class="text-right">TOTAL</th>
                <th class="text-right">{{ format_rupiah($totalPemasukan) }}</th>
                <th class="text-right">{{ format_rupiah($totalPengeluaran) }}</th>
            </tr>
            <tr>
                <th colspan="4" class="text-right">SELISIH KAS PERIODE INI</th>
                <th colspan="2" class="text-right">{{ format_rupiah($saldoPeriode) }}</th>
            </tr>
        </tbody>
    </table>
</body>
</html>