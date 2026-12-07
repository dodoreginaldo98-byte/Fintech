@extends('layouts.app')

@section('title', 'Jenis Biaya')
@section('page-title', 'Data Jenis Biaya Sekolah')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item active">Jenis Biaya</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.jenis-biaya.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari jenis biaya...">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-magnifying-glass"></i></button>
            @if($cari)
                <a href="{{ route($prefix . '.jenis-biaya.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route($prefix . '.jenis-biaya.create') }}" class="btn btn-sp-teal">
            <i class="fa-solid fa-plus me-1"></i> Tambah Jenis Biaya
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Biaya</th>
                    <th>Nominal</th>
                    <th>Tipe Tagihan</th>
                    <th>Status</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenisBiaya as $index => $item)
                <tr>
                    <td>{{ $jenisBiaya->firstItem() + $index }}</td>
                    <td class="fw-bold">{{ $item->nama }}</td>
                    <td class="fw-semibold text-dark">{{ format_rupiah($item->nominal) }}</td>
                    <td><span class="badge bg-light text-dark border text-capitalize">{{ $item->tipe }}</span></td>
                    <td>
                        @if($item->aktif)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.jenis-biaya.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route($prefix . '.jenis-biaya.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="{{ $item->nama }}">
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
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data jenis biaya.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $jenisBiaya->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection