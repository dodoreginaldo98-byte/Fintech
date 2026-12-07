<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tagihan {{ $tagihan->nomor_tagihan }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        .kop { border-bottom: 2px solid #0b2e33; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h2 { margin: 0; color: #0b2e33; }
        .kop p { margin: 2px 0; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-data th, .table-data td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .table-data th { background-color: #eef7f6; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>{{ $sekolah->nama_sekolah ?? 'SEKOLAH MENENGAH PERTAMA SPPEDIA' }}</h2>
        <p>{{ $sekolah->alamat ?? 'Jl. Pendidikan No. 123, Indonesia' }} | Telp: {{ $sekolah->telepon ?? '-' }}</p>
    </div>

    <h3 style="text-align: center; text-decoration: underline;">SURAT PEMBERITAHUAN TAGIHAN</h3>

    <table>
        <tr>
            <td width="130">No. Tagihan</td>
            <td>: <strong>{{ $tagihan->nomor_tagihan }}</strong></td>
            <td width="110">Tanggal Cetak</td>
            <td>: {{ format_tanggal(now()) }}</td>
        </tr>
        <tr>
            <td>Nama Siswa</td>
            <td>: {{ $tagihan->siswa->nama }} (NIS: {{ $tagihan->siswa->nis }})</td>
            <td>Kelas</td>
            <td>: {{ $tagihan->siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th>Deskripsi Biaya</th>
                <th>Periode</th>
                <th>Jatuh Tempo</th>
                <th class="text-right">Nominal Tagihan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $tagihan->jenisBiaya->nama }}</td>
                <td>{{ $tagihan->periode }}</td>
                <td>{{ format_tanggal($tagihan->jatuh_tempo) }}</td>
                <td class="text-right">{{ format_rupiah($tagihan->jumlah) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>Sudah Dibayar</strong></td>
                <td class="text-right">{{ format_rupiah($totalTerbayar) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>Sisa Yang Harus Dibayar</strong></td>
                <td class="text-right"><strong>{{ format_rupiah(max(0, $tagihan->jumlah - $totalTerbayar)) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 30px; text-align: right;">
        Bendahara Sekolah,<br><br><br><br>
        <strong>( _______________________ )</strong>
    </p>
</body>
</html>