@extends('layouts.app')

@section('title', 'Data Pembayaran')
@section('page-title', 'Riwayat & Verifikasi Pembayaran')

@section('breadcrumb')
    <li class="breadcrumb-item">Tagihan & Pembayaran</li>
    <li class="breadcrumb-item active">Pembayaran</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.pembayaran.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 220px;" placeholder="Kode bayar / Siswa / NIS...">
            <select name="metode" class="form-select" style="width: 145px;">
                <option value="">Semua Metode</option>
                <option value="tunai" {{ $metode == 'tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="qris" {{ $metode == 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="va" {{ $metode == 'va' ? 'selected' : '' }}>Virtual Account</option>
                <option value="ewallet" {{ $metode == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
            </select>
            <select name="status" class="form-select" style="width: 145px;">
                <option value="">Semua Status</option>
                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="berhasil" {{ $status == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
                <option value="gagal" {{ $status == 'gagal' ? 'selected' : '' }}>Gagal</option>
            </select>
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            @if($cari || $metode || $status)
                <a href="{{ route($prefix . '.pembayaran.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route($prefix . '.pembayaran.create') }}" class="btn btn-sp-teal flex-shrink-0">
            <i class="fa-solid fa-plus me-1"></i> Catat Pembayaran Tunai
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Kode Bayar</th>
                    <th>Siswa & Tagihan</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Jumlah Bayar</th>
                    <th>Status</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $item)
                <tr>
                    <td class="fw-semibold small">{{ $item->kode_pembayaran }}</td>
                    <td>
                        <div class="fw-bold">{{ $item->tagihan->siswa->nama }}</div>
                        <small class="text-muted">{{ $item->tagihan->jenisBiaya->nama }} ({{ $item->tagihan->periode }})</small>
                    </td>
                    <td class="small">{{ format_tanggal($item->tanggal_bayar) }}</td>
                    <td><span class="badge bg-light text-dark border text-uppercase">{{ $item->metode }}</span></td>
                    <td class="fw-bold text-success">{{ format_rupiah($item->jumlah_bayar) }}</td>
                    <td>
                        @if($item->status === 'berhasil')
                            <span class="badge bg-success">Berhasil</span>
                        @elseif($item->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-danger">Gagal</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->status === 'pending')
                            <form action="{{ route($prefix . '.pembayaran.verifikasi', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="berhasil">
                                <button type="submit" class="btn btn-success btn-sm" title="Setujui Pembayaran">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                            <form action="{{ route($prefix . '.pembayaran.verifikasi', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="gagal">
                                <button type="submit" class="btn btn-danger btn-sm" title="Tolak">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </form>
                        @elseif($item->status === 'berhasil')
                            <a href="{{ route($prefix . '.pembayaran.kwitansi', $item) }}" target="_blank" class="btn btn-primary btn-sm" title="Cetak Kwitansi PDF">
                                <i class="fa-solid fa-file-pdf me-1"></i> Kwitansi
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pembayaran->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection