@extends('layouts.app')

@section('title', isset($posAnggaran) ? 'Edit Pos Anggaran' : 'Tambah Pos Anggaran')
@section('page-title', isset($posAnggaran) ? 'Edit Pos Anggaran' : 'Tambah Pos Anggaran')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.pos-anggaran.index') }}">Pos Anggaran</a></li>
    <li class="breadcrumb-item active">{{ isset($posAnggaran) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 600px;">
    <form action="{{ isset($posAnggaran) ? route($prefix . '.pos-anggaran.update', $posAnggaran) : route($prefix . '.pos-anggaran.store') }}" method="POST">
        @csrf
        @if(isset($posAnggaran)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-5 mb-3">
                <label class="form-label fw-semibold">Kode Pos <span class="text-danger">*</span></label>
                <input type="text" name="kode" value="{{ old('kode', $posAnggaran->kode ?? '') }}" class="form-control @error('kode') is-invalid @enderror" placeholder="OUT-01 / IN-01" required>
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-7 mb-3">
                <label class="form-label fw-semibold">Tipe Arus Kas <span class="text-danger">*</span></label>
                <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                    <option value="pengeluaran" {{ old('tipe', $posAnggaran->tipe ?? '') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    <option value="pemasukan" {{ old('tipe', $posAnggaran->tipe ?? '') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                </select>
                @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Nama Pos Anggaran <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $posAnggaran->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Gaji & Honor, Sarana & Prasarana" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            <a href="{{ route($prefix . '.pos-anggaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection