@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item active">Data Kelas</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.kelas.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama kelas atau tingkat...">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-magnifying-glass"></i></button>
            @if($cari)
                <a href="{{ route($prefix . '.kelas.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route($prefix . '.kelas.create') }}" class="btn btn-sp-teal">
            <i class="fa-solid fa-plus me-1"></i> Tambah Kelas
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Tingkat</th>
                    <th>Nama Kelas</th>
                    <th>Jumlah Siswa</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $index => $item)
                <tr>
                    <td>{{ $kelas->firstItem() + $index }}</td>
                    <td><span class="badge bg-info text-dark">{{ $item->tingkat }}</span></td>
                    <td class="fw-bold">{{ $item->nama_kelas }}</td>
                    <td>{{ $item->siswa_count }} Siswa</td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.kelas.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route($prefix . '.kelas.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="Kelas {{ $item->nama_kelas }}">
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
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data kelas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $kelas->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection