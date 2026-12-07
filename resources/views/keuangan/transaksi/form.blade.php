@extends('layouts.app')

@section('title', isset($transaksi) ? 'Edit Transaksi' : 'Catat Transaksi Keuangan')
@section('page-title', isset($transaksi) ? 'Edit Transaksi Keuangan' : 'Catat Transaksi Keuangan')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.transaksi.index') }}">Transaksi Keuangan</a></li>
    <li class="breadcrumb-item active">{{ isset($transaksi) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 750px;">
    <form action="{{ isset($transaksi) ? route($prefix . '.transaksi.update', $transaksi) : route($prefix . '.transaksi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($transaksi)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" value="{{ old('tanggal', isset($transaksi) ? $transaksi->tanggal->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('tanggal') is-invalid @enderror" required>
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Jenis Transaksi <span class="text-danger">*</span></label>
                <select name="jenis" id="selectJenis" class="form-select @error('jenis') is-invalid @enderror" required>
                    <option value="pengeluaran" {{ old('jenis', $transaksi->jenis ?? 'pengeluaran') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    <option value="pemasukan" {{ old('jenis', $transaksi->jenis ?? '') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                </select>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                <select name="tahun_ajaran_id" class="form-select @error('tahun_ajaran_id') is-invalid @enderror" required>
                    @foreach($daftarTahunAjaran as $ta)
                        <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $transaksi->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->nama }} {{ $ta->aktif ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-7 mb-3">
                <label class="form-label fw-semibold">Pos Anggaran <span class="text-danger">*</span></label>
                <select name="pos_anggaran_id" class="form-select @error('pos_anggaran_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Pos Anggaran --</option>
                    @foreach($daftarPos as $pos)
                        <option value="{{ $pos->id }}" {{ old('pos_anggaran_id', $transaksi->pos_anggaran_id ?? '') == $pos->id ? 'selected' : '' }}>
                            [{{ $pos->kode }}] {{ $pos->nama }} ({{ ucfirst($pos->tipe) }})
                        </option>
                    @endforeach
                </select>
                @error('pos_anggaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-5 mb-3">
                <label class="form-label fw-semibold">Nominal (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="jumlah" value="{{ old('jumlah', isset($transaksi) ? (int)$transaksi->jumlah : '') }}" class="form-control @error('jumlah') is-invalid @enderror" min="100" placeholder="500000" required>
                @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Keterangan / Uraian Transaksi <span class="text-danger">*</span></label>
            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" placeholder="Misal: Pembelian ATK & kertas ujian semester ganjil" required>{{ old('keterangan', $transaksi->keterangan ?? '') }}</textarea>
            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Lampiran Bukti Transaksi (Opsional — JPG, PNG, PDF maks 2 MB)</label>
            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('bukti') is-invalid @enderror">
            @error('bukti') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan Transaksi</button>
            <a href="{{ route($prefix . '.transaksi.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection