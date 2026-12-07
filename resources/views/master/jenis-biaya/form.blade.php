@extends('layouts.app')

@section('title', isset($jenisBiaya) ? 'Edit Jenis Biaya' : 'Tambah Jenis Biaya')
@section('page-title', isset($jenisBiaya) ? 'Edit Jenis Biaya' : 'Tambah Jenis Biaya')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.jenis-biaya.index') }}">Jenis Biaya</a></li>
    <li class="breadcrumb-item active">{{ isset($jenisBiaya) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 650px;">
    <form action="{{ isset($jenisBiaya) ? route($prefix . '.jenis-biaya.update', $jenisBiaya) : route($prefix . '.jenis-biaya.store') }}" method="POST">
        @csrf
        @if(isset($jenisBiaya)) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Jenis Biaya <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $jenisBiaya->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: SPP Bulanan, Uang Gedung" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nominal (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="nominal" value="{{ old('nominal', isset($jenisBiaya) ? (int)$jenisBiaya->nominal : '') }}" class="form-control @error('nominal') is-invalid @enderror" placeholder="300000" min="0" required>
                @error('nominal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tipe Tagihan <span class="text-danger">*</span></label>
                <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="bulanan" {{ old('tipe', $jenisBiaya->tipe ?? '') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ old('tipe', $jenisBiaya->tipe ?? '') == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                    <option value="sekali" {{ old('tipe', $jenisBiaya->tipe ?? '') == 'sekali' ? 'selected' : '' }}>Sekali Bayar</option>
                </select>
                @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4 form-check form-switch">
            <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" {{ old('aktif', $jenisBiaya->aktif ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="aktif">Status Aktif</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            <a href="{{ route($prefix . '.jenis-biaya.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection