@extends('layouts.app')

@section('title', 'Detail Tagihan')
@section('page-title', 'Detail Tagihan Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Tagihan & Pembayaran</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.tagihan.index') }}">Tagihan Siswa</a></li>
    <li class="breadcrumb-item active">{{ $tagihan->nomor_tagihan }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-sp p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Informasi Tagihan</h5>
                <a href="{{ route($prefix . '.tagihan.cetak', $tagihan) }}" target="_blank" class="btn btn-outline-dark btn-sm">
                    <i class="fa-solid fa-print me-1"></i> Cetak PDF
                </a>
            </div>
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="text-muted" width="140">No. Tagihan</td>
                    <td class="fw-bold">: {{ $tagihan->nomor_tagihan }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Nama Siswa</td>
                    <td class="fw-bold">: {{ $tagihan->siswa->nama }} ({{ $tagihan->siswa->nis }})</td>
                </tr>
                <tr>
                    <td class="text-muted">Kelas</td>
                    <td>: {{ $tagihan->siswa->kelas->nama_kelas ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Jenis Biaya</td>
                    <td>: {{ $tagihan->jenisBiaya->nama }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Periode</td>
                    <td>: {{ $tagihan->periode }} ({{ $tagihan->tahunAjaran->nama }})</td>
                </tr>
                <tr>
                    <td class="text-muted">Jatuh Tempo</td>
                    <td>: {{ format_tanggal($tagihan->jatuh_tempo) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Total Tagihan</td>
                    <td class="fw-bold">: {{ format_rupiah($tagihan->jumlah) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Sudah Dibayar</td>
                    <td class="text-success fw-bold">: {{ format_rupiah($totalTerbayar) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Sisa Tagihan</td>
                    <td class="text-danger fw-bold">: {{ format_rupiah($sisaTagihan) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Status</td>
                    <td>:
                        @if($tagihan->status === 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($tagihan->status === 'sebagian')
                            <span class="badge bg-warning text-dark">Sebagian</span>
                        @else
                            <span class="badge bg-danger">Belum Bayar</span>
                        @endif
                    </td>
                </tr>
            </table>

            @if($tagihan->status !== 'lunas')
                <a href="{{ route($prefix . '.pembayaran.create', ['tagihan_id' => $tagihan->id]) }}" class="btn btn-sp-teal w-100 mt-2">
                    <i class="fa-solid fa-money-bill-wave me-1"></i> Catat Pembayaran Tunai
                </a>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-sp p-4">
            <h5 class="fw-bold mb-3">Riwayat Pembayaran Tagihan Ini</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-sp">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Kwitansi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tagihan->pembayaran as $bayar)
                        <tr>
                            <td class="small fw-semibold">{{ $bayar->kode_pembayaran }}</td>
                            <td class="small">{{ format_tanggal($bayar->tanggal_bayar) }}</td>
                            <td class="text-uppercase small">{{ $bayar->metode }}</td>
                            <td class="fw-bold">{{ format_rupiah($bayar->jumlah_bayar) }}</td>
                            <td>
                                @if($bayar->status === 'berhasil')
                                    <span class="badge bg-success">Berhasil</span>
                                @elseif($bayar->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Gagal</span>
                                @endif
                            </td>
                            <td>
                                @if($bayar->status === 'berhasil')
                                    <a href="{{ route($prefix . '.pembayaran.kwitansi', $bayar) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada pembayaran untuk tagihan ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection