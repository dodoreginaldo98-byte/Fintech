@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi & Lampiran Bukti')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.transaksi.index') }}">Transaksi Keuangan</a></li>
    <li class="breadcrumb-item active">{{ $transaksi->kode }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-sp p-4">
            <h5 class="fw-bold mb-3">Rincian Transaksi</h5>
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="text-muted" width="130">Kode Transaksi</td>
                    <td class="fw-bold">: {{ $transaksi->kode }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Tanggal</td>
                    <td>: {{ format_tanggal($transaksi->tanggal) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Jenis</td>
                    <td>:
                        @if($transaksi->jenis === 'pemasukan')
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengeluaran</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Pos Anggaran</td>
                    <td>: [{{ $transaksi->posAnggaran->kode }}] {{ $transaksi->posAnggaran->nama }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Tahun Ajaran</td>
                    <td>: {{ $transaksi->tahunAjaran->nama }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Nominal</td>
                    <td class="fw-bold fs-5 text-dark">: {{ format_rupiah($transaksi->jumlah) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Dicatat Oleh</td>
                    <td>: {{ $transaksi->pembuat->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Keterangan</td>
                    <td>: {{ $transaksi->keterangan }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-sp p-4">
            <h5 class="fw-bold mb-3">Bukti Transaksi (Nota / Kwitansi / Faktur)</h5>

            <form action="{{ route($prefix . '.bukti.store', $transaksi) }}" method="POST" enctype="multipart/form-data" class="mb-4 p-3 bg-light rounded border">
                @csrf
                <label class="form-label small fw-bold">Unggah Bukti Baru (JPG, PNG, PDF — Maks 2 MB)</label>
                <div class="input-group">
                    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('bukti') is-invalid @enderror" required>
                    <button type="submit" class="btn btn-sp-teal">
                        <i class="fa-solid fa-upload me-1"></i> Unggah
                    </button>
                </div>
                @error('bukti') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle table-sp">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi->buktiTransaksi as $bukti)
                        <tr>
                            <td>
                                <i class="fa-regular {{ str_contains($bukti->tipe_file, 'pdf') ? 'fa-file-pdf text-danger' : 'fa-file-image text-primary' }} me-2"></i>
                                <a href="{{ asset('storage/' . $bukti->path) }}" target="_blank" class="text-decoration-none fw-semibold">
                                    {{ $bukti->nama_file }}
                                </a>
                            </td>
                            <td class="small text-muted">{{ number_format($bukti->ukuran / 1024, 1) }} KB</td>
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $bukti->path) }}" target="_blank" class="btn btn-primary btn-sm" title="Lihat">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route($prefix . '.bukti.download', $bukti) }}" class="btn btn-success btn-sm" title="Unduh">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <form action="{{ route($prefix . '.bukti.destroy', $bukti) }}" method="POST" class="d-inline form-hapus" data-nama="File {{ $bukti->nama_file }}">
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
                            <td colspan="3" class="text-center text-muted py-4">Belum ada file bukti yang dilampirkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection