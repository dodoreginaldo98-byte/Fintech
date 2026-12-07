@extends('layouts.app')

@section('title', 'Rencana Anggaran')
@section('page-title', 'Rencana Anggaran Belanja & Pendapatan (RAB)')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item active">Rencana Anggaran</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.anggaran.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="tahun_ajaran_id" class="form-select" style="width: 190px;">
                @foreach($daftarTahunAjaran as $ta)
                    <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>
                        TA {{ $ta->nama }} {{ $ta->aktif ? '(Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 220px;" placeholder="Cari nama pos anggaran...">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Tampilkan</button>
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route($prefix . '.pos-anggaran.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-folder-tree me-1"></i> Kelola Pos
            </a>
            <a href="{{ route($prefix . '.anggaran.create') }}" class="btn btn-sp-teal">
                <i class="fa-solid fa-plus me-1"></i> Tambah Anggaran
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Tahun Ajaran</th>
                    <th>Kode Pos</th>
                    <th>Nama Pos Anggaran</th>
                    <th>Tipe</th>
                    <th>Pagu Anggaran</th>
                    <th>Keterangan</th>
                    <th width="130" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggaran as $item)
                <tr>
                    <td>{{ $item->tahunAjaran->nama }}</td>
                    <td class="fw-semibold">{{ $item->posAnggaran->kode }}</td>
                    <td class="fw-bold">{{ $item->posAnggaran->nama }}</td>
                    <td>
                        @if($item->posAnggaran->tipe === 'pemasukan')
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="fw-bold text-dark">{{ format_rupiah($item->jumlah_anggaran) }}</td>
                    <td class="small text-muted">{{ $item->keterangan ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.anggaran.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route($prefix . '.anggaran.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="Anggaran {{ $item->posAnggaran->nama }}">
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
                    <td colspan="7" class="text-center text-muted py-4">Belum ada rencana anggaran pada tahun ajaran ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $anggaran->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection