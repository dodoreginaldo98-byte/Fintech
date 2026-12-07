@extends('layouts.app')

@section('title', 'Bukti Transaksi')
@section('page-title', 'Arsip Bukti Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item active">Bukti Transaksi</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex justify-content-between mb-3">
        <form action="{{ route($prefix . '.bukti.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 260px;" placeholder="Cari nama file / kode transaksi...">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-magnifying-glass"></i></button>
            @if($cari)
                <a href="{{ route($prefix . '.bukti.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Nama File</th>
                    <th>Transaksi Terkait</th>
                    <th>Pos Anggaran</th>
                    <th>Tanggal Upload</th>
                    <th>Ukuran</th>
                    <th width="140" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarBukti as $bukti)
                <tr>
                    <td class="fw-semibold">
                        <i class="fa-regular {{ str_contains($bukti->tipe_file, 'pdf') ? 'fa-file-pdf text-danger' : 'fa-file-image text-primary' }} me-2"></i>
                        {{ $bukti->nama_file }}
                    </td>
                    <td>
                        <a href="{{ route($prefix . '.transaksi.show', $bukti->transaksiKeuangan) }}" class="fw-bold text-decoration-none">
                            {{ $bukti->transaksiKeuangan->kode }}
                        </a>
                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($bukti->transaksiKeuangan->keterangan, 40) }}</div>
                    </td>
                    <td>{{ $bukti->transaksiKeuangan->posAnggaran->nama ?? '-' }}</td>
                    <td class="small">{{ format_tanggal($bukti->created_at) }}</td>
                    <td class="small text-muted">{{ number_format($bukti->ukuran / 1024, 1) }} KB</td>
                    <td class="text-center">
                        <a href="{{ asset('storage/' . $bukti->path) }}" target="_blank" class="btn btn-primary btn-sm" title="Lihat File">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route($prefix . '.bukti.download', $bukti) }}" class="btn btn-success btn-sm" title="Unduh File">
                            <i class="fa-solid fa-download"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada arsip bukti transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $daftarBukti->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection