@extends('layouts.app')

@section('title', 'Tagihan Siswa')
@section('page-title', 'Daftar Tagihan Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Tagihan & Pembayaran</li>
    <li class="breadcrumb-item active">Tagihan Siswa</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.tagihan.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 210px;" placeholder="No. Tagihan / Nama / NIS...">
            <select name="kelas_id" class="form-select" style="width: 150px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select" style="width: 155px;">
                <option value="">Semua Status</option>
                <option value="belum_bayar" {{ $status == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="sebagian" {{ $status == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                <option value="lunas" {{ $status == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
            <input type="text" name="periode" value="{{ $periode }}" class="form-control" style="width: 140px;" placeholder="Periode (2026-12)">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            @if($cari || $kelasId || $status || $periode)
                <a href="{{ route($prefix . '.tagihan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route($prefix . '.tagihan.generate') }}" class="btn btn-sp-teal flex-shrink-0">
            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Generate Tagihan Massal
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>No. Tagihan</th>
                    <th>Siswa</th>
                    <th>Jenis Biaya</th>
                    <th>Periode</th>
                    <th>Nominal</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihan as $item)
                @php
                    $terbayar = $item->total_terbayar ?? 0;
                    $terlambat = $item->status !== 'lunas' && $item->jatuh_tempo->isPast();
                @endphp
                <tr>
                    <td class="fw-semibold small">{{ $item->nomor_tagihan }}</td>
                    <td>
                        <div class="fw-bold">{{ $item->siswa->nama }}</div>
                        <small class="text-muted">{{ $item->siswa->nis }} • {{ $item->siswa->kelas->nama_kelas ?? '-' }}</small>
                    </td>
                    <td>{{ $item->jenisBiaya->nama }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $item->periode }}</span></td>
                    <td>
                        <div class="fw-bold">{{ format_rupiah($item->jumlah) }}</div>
                        @if($terbayar > 0 && $item->status !== 'lunas')
                            <small class="text-success">Dibayar: {{ format_rupiah($terbayar) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="{{ $terlambat ? 'text-danger fw-bold' : '' }}">
                            {{ format_tanggal($item->jatuh_tempo) }}
                        </span>
                    </td>
                    <td>
                        @if($item->status === 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($item->status === 'sebagian')
                            <span class="badge bg-warning text-dark">Sebagian</span>
                        @elseif($terlambat)
                            <span class="badge bg-danger">Menunggak</span>
                        @else
                            <span class="badge bg-secondary">Belum Bayar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route($prefix . '.tagihan.show', $item) }}" class="btn btn-primary btn-sm" title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route($prefix . '.tagihan.cetak', $item) }}" target="_blank" class="btn btn-outline-dark btn-sm" title="Cetak PDF">
                            <i class="fa-solid fa-print"></i>
                        </a>
                        @if($item->status === 'belum_bayar')
                        <form action="{{ route($prefix . '.tagihan.destroy', $item) }}" method="POST" class="d-inline form-hapus" data-nama="Tagihan {{ $item->nomor_tagihan }}">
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
                    <td colspan="8" class="text-center text-muted py-4">Belum ada data tagihan. Gunakan tombol <strong>Generate Tagihan Massal</strong> untuk membuat tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $tagihan->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection