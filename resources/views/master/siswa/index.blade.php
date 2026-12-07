@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item active">Data Siswa</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.siswa.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 240px;" placeholder="Cari NIS atau nama siswa...">
            <select name="kelas_id" class="form-select" style="width: 170px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-magnifying-glass me-1"></i> Filter</button>
            @if($cari || $kelasId)
                <a href="{{ route($prefix . '.siswa.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route($prefix . '.siswa.create') }}" class="btn btn-sp-teal">
            <i class="fa-solid fa-plus me-1"></i> Tambah Siswa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th>L/P</th>
                    <th>Kelas</th>
                    <th>Akun Orang Tua</th>
                    <th>Status</th>
                    <th width="130" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $index => $item)
                <tr>
                    <td>{{ $siswa->firstItem() + $index }}</td>
                    <td class="fw-semibold">{{ $item->nis }}</td>
                    <td class="fw-bold">{{ $item->nama }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td><span class="badge bg-info text-dark">{{ $item->kelas->nama_kelas ?? '-' }}</span></td>
                    <td>
                        @if($item->orangTua)
                            <span class="small text-dark"><i class="fa-solid fa-user-check text-success me-1"></i> {{ $item->orangTua->name }}</span>
                        @else
                            <span class="small text-muted fst-italic">Belum terhubung</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status === 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @elseif($item->status === 'lulus')
                            <span class="badge bg-primary">Lulus</span>
                        @else
                            <span class="badge bg-danger">Keluar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.siswa.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route($prefix . '.siswa.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="Siswa {{ $item->nama }}">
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
                    <td colspan="8" class="text-center text-muted py-4">Tidak ada data siswa yang ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $siswa->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection