@extends('layouts.app')

@section('title', 'Pos Anggaran')
@section('page-title', 'Daftar Pos Anggaran')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item active">Pos Anggaran</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.pos-anggaran.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 220px;" placeholder="Cari kode / nama pos...">
            <select name="tipe" class="form-select" style="width: 160px;">
                <option value="">Semua Tipe</option>
                <option value="pemasukan" {{ $tipe == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ $tipe == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            @if($cari || $tipe)
                <a href="{{ route($prefix . '.pos-anggaran.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route($prefix . '.pos-anggaran.create') }}" class="btn btn-sp-teal">
            <i class="fa-solid fa-plus me-1"></i> Tambah Pos Anggaran
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th width="110">Kode</th>
                    <th>Nama Pos Anggaran</th>
                    <th width="150">Tipe</th>
                    <th width="140" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posAnggaran as $item)
                <tr>
                    <td class="fw-bold">{{ $item->kode }}</td>
                    <td class="fw-semibold">{{ $item->nama }}</td>
                    <td>
                        @if($item->tipe === 'pemasukan')
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.pos-anggaran.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route($prefix . '.pos-anggaran.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="Pos {{ $item->nama }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada data pos anggaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $posAnggaran->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection