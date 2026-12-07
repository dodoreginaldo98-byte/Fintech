@extends('layouts.app')

@section('title', 'Laporan Arus Kas')
@section('page-title', 'Laporan Arus Kas Sekolah')

@section('breadcrumb')
    <li class="breadcrumb-item">Laporan</li>
    <li class="breadcrumb-item active">Arus Kas</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4 mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
        <form action="{{ route($prefix . '.laporan.arus-kas') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
            <div>
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control">
            </div>
            <div>
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Tampilkan</button>
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route($prefix . '.laporan.arus-kas.pdf', ['tanggal_mulai' => $tanggalMulai, 'tanggal_akhir' => $tanggalAkhir]) }}" target="_blank" class="btn btn-danger">
                <i class="fa-solid fa-file-pdf me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route($prefix . '.laporan.arus-kas.excel', ['tanggal_mulai' => $tanggalMulai, 'tanggal_akhir' => $tanggalAkhir]) }}" class="btn btn-success">
                <i class="fa-solid fa-file-excel me-1"></i> Ekspor Excel
            </a>
        </div>
    </div>
</div>

<!-- Ringkasan Periode -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-success">
            <div class="small text-muted fw-semibold">Total Pemasukan Periode Ini</div>
            <h4 class="fw-bold text-success mb-0 mt-1">{{ format_rupiah($totalPemasukan) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-danger">
            <div class="small text-muted fw-semibold">Total Pengeluaran Periode Ini</div>
            <h4 class="fw-bold text-danger mb-0 mt-1">{{ format_rupiah($totalPengeluaran) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-primary">
            <div class="small text-muted fw-semibold">Selisih / Surplus Arus Kas</div>
            <h4 class="fw-bold text-primary mb-0 mt-1">{{ format_rupiah($saldoPeriode) }}</h4>
        </div>
    </div>
</div>

<div class="card card-sp p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Pos Anggaran</th>
                    <th>Keterangan</th>
                    <th class="text-end">Pemasukan</th>
                    <th class="text-end">Pengeluaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $item)
                <tr>
                    <td class="small">{{ format_tanggal($item->tanggal) }}</td>
                    <td class="small fw-semibold">{{ $item->kode }}</td>
                    <td>{{ $item->posAnggaran->nama ?? '-' }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td class="text-end text-success fw-semibold">
                        {{ $item->jenis === 'pemasukan' ? format_rupiah($item->jumlah) : '-' }}
                    </td>
                    <td class="text-end text-danger fw-semibold">
                        {{ $item->jenis === 'pengeluaran' ? format_rupiah($item->jumlah) : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada rentang tanggal tersebut.</td>
                </tr>
                @endforelse
            </tbody>
            @if($transaksi->isNotEmpty())
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="4" class="text-end">TOTAL</td>
                    <td class="text-end text-success">{{ format_rupiah($totalPemasukan) }}</td>
                    <td class="text-end text-danger">{{ format_rupiah($totalPengeluaran) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection