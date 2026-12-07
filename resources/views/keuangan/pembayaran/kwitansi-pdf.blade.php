<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi {{ $pembayaran->kode_pembayaran }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1c2b2d; }
        .box { border: 2px solid #0b2e33; padding: 20px; border-radius: 6px; }
        .header { border-bottom: 2px solid #00808f; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #0b2e33; font-size: 18px; }
        .header p { margin: 2px 0; font-size: 11px; color: #555; }
        .title { text-align: center; background: #eef7f6; padding: 6px; font-weight: bold; font-size: 14px; letter-spacing: 1px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 6px 4px; vertical-align: top; }
        .nominal-box { background: #eef7f6; border: 1px dashed #00808f; padding: 10px 15px; font-size: 16px; font-weight: bold; color: #0b2e33; margin: 15px 0; }
        .badge-lunas { display: inline-block; border: 2px solid #198754; color: #198754; padding: 4px 12px; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="header">
            <h2>{{ $sekolah->nama_sekolah ?? 'SMP IT SPPEDIA NUSANTARA' }}</h2>
            <p>{{ $sekolah->alamat ?? 'Jl. Pendidikan No. 123, Indonesia' }} • Telp: {{ $sekolah->telepon ?? '-' }}</p>
        </div>

        <div class="title">KWITANSI PEMBAYARAN RESMI</div>

        <table>
            <tr>
                <td width="150">Kode Pembayaran</td>
                <td>: <strong>{{ $pembayaran->kode_pembayaran }}</strong></td>
                <td width="120">Tanggal Bayar</td>
                <td>: {{ format_tanggal($pembayaran->tanggal_bayar) }}</td>
            </tr>
            <tr>
                <td>Sudah Terima Dari</td>
                <td>: <strong>{{ $pembayaran->tagihan->siswa->nama }}</strong> (NIS: {{ $pembayaran->tagihan->siswa->nis }})</td>
                <td>Kelas</td>
                <td>: {{ $pembayaran->tagihan->siswa->kelas->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <td>Untuk Pembayaran</td>
                <td>: {{ $pembayaran->tagihan->jenisBiaya->nama }} — Periode {{ $pembayaran->tagihan->periode }}</td>
                <td>Metode Bayar</td>
                <td style="text-transform: uppercase;">: {{ $pembayaran->metode }}</td>
            </tr>
            <tr>
                <td>Nomor Tagihan</td>
                <td>: {{ $pembayaran->tagihan->nomor_tagihan }}</td>
                <td>Status Tagihan</td>
                <td style="text-transform: uppercase;">: <strong>{{ str_replace('_', ' ', $pembayaran->tagihan->status) }}</strong></td>
            </tr>
        </table>

        <div class="nominal-box">
            Jumlah Diterima: {{ format_rupiah($pembayaran->jumlah_bayar) }}
        </div>

        <table>
            <tr>
                <td width="60%" style="vertical-align: middle;">
                    <span class="badge-lunas">PEMBAYARAN SAH & TERVERIFIKASI</span>
                </td>
                <td style="text-align: center;">
                    Diterima / Diverifikasi oleh,<br><br><br><br>
                    <strong>{{ $pembayaran->verifikator->name ?? 'Bendahara Sekolah' }}</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>