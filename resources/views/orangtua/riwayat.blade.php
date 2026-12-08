@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')
@section('page-title', 'Riwayat Pembayaran & Kwitansi Digital')

@section('breadcrumb')
    <li class="breadcrumb-item">Portal Orang Tua</li>
    <li class="breadcrumb-item active">Riwayat & Kwitansi</li>
@endsection

@section('content')
<div class="card card-sp p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Kode Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Siswa & Tagihan</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th width="130" class="text-center">Kwitansi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPembayaran as $p)
                <tr>
                    <td class="fw-bold small">{{ $p->kode_pembayaran }}</td>
                    <td class="small">{{ format_tanggal($p->tanggal_bayar) }}</td>
                    <td>
                        <div class="fw-semibold">{{ $p->tagihan->siswa->nama }}</div>
                        <small class="text-muted">{{ $p->tagihan->jenisBiaya->nama ?? '-' }}</small>
                    </td>
                    <td class="text-capitalize small">{{ $p->metode }}</td>
                    <td class="fw-bold text-dark">{{ format_rupiah($p->jumlah_bayar) }}</td>
                    <td>
                        @if($p->status === 'berhasil')
                            <span class="badge bg-success">Terverifikasi</span>
                        @elseif($p->status === 'menunggu_verifikasi')
                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($p->status === 'berhasil')
                            <a href="{{ route('orangtua.pembayaran.kwitansi', $p) }}" target="_blank" class="btn btn-danger btn-sm">
                                <i class="fa-solid fa-file-pdf me-1"></i> PDF
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $daftarPembayaran->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection