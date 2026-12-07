@extends('layouts.app')

@section('title', 'Transaksi Keuangan')
@section('page-title', 'Jurnal Transaksi Keuangan')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item active">Transaksi Keuangan</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.transaksi.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 190px;" placeholder="Kode / keterangan...">
            <select name="jenis" class="form-select" style="width: 150px;">
                <option value="">Semua Jenis</option>
                <option value="pemasukan" {{ $jenis == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ $jenis == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            <select name="pos_anggaran_id" class="form-select" style="width: 185px;">
                <option value="">Semua Pos Anggaran</option>
                @foreach($daftarPos as $pos)
                    <option value="{{ $pos->id }}" {{ $posId == $pos->id ? 'selected' : '' }}>{{ $pos->kode }} - {{ $pos->nama }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control" style="width: 145px;" title="Dari Tanggal">
            <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control" style="width: 145px;" title="Sampai Tanggal">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter"></i></button>
            @if($cari || $jenis || $posId || $tanggalMulai || $tanggalAkhir)
                <a href="{{ route($prefix . '.transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route($prefix . '.transaksi.create') }}" class="btn btn-sp-teal flex-shrink-0">
            <i class="fa-solid fa-plus me-1"></i> Catat Transaksi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Kode & Tanggal</th>
                    <th>Pos Anggaran</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                    <th>Bukti</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $item)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $item->kode }}</div>
                        <small class="text-muted">{{ format_tanggal($item->tanggal) }}</small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $item->posAnggaran->kode }}</span>
                        <div class="small fw-semibold">{{ $item->posAnggaran->nama }}</div>
                    </td>
                    <td>
                        {{ $item->keterangan }}
                        @if($item->pembayaran_id)
                            <span class="badge bg-info text-dark ms-1">Otomatis Pembayaran</span>
                        @endif
                    </td>
                    <td>
                        @if($item->jenis === 'pemasukan')
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="fw-bold {{ $item->jenis === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                        {{ $item->jenis === 'pemasukan' ? '+' : '-' }} {{ format_rupiah($item->jumlah) }}
                    </td>
                    <td>
                        <span class="badge bg-secondary">{{ $item->bukti_transaksi_count }} File</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.transaksi.show', $item) }}" class="btn btn-primary btn-sm" title="Detail & Bukti">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        @if(!$item->pembayaran_id)
                            <a href="{{ route($prefix . '.transaksi.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route($prefix . '.transaksi.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="Transaksi {{ $item->kode }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data transaksi keuangan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $transaksi->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection