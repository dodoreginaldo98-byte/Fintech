@extends('layouts.app')

@section('title', isset($tahunAjaran) ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran')
@section('page-title', isset($tahunAjaran) ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.tahun-ajaran.index') }}">Tahun Ajaran</a></li>
    <li class="breadcrumb-item active">{{ isset($tahunAjaran) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 650px;">
    <form action="{{ isset($tahunAjaran) ? route($prefix . '.tahun-ajaran.update', $tahunAjaran) : route($prefix . '.tahun-ajaran.store') }}" method="POST">
        @csrf
        @if(isset($tahunAjaran)) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $tahunAjaran->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: 2026/2027" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($tahunAjaran) ? $tahunAjaran->tanggal_mulai->format('Y-m-d') : '') }}" class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
                @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($tahunAjaran) ? $tahunAjaran->tanggal_selesai->format('Y-m-d') : '') }}" class="form-control @error('tanggal_selesai') is-invalid @enderror" required>
                @error('tanggal_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4 form-check form-switch">
            <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" {{ old('aktif', $tahunAjaran->aktif ?? false) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="aktif">Jadikan Tahun Ajaran Aktif</label>
            <div class="form-text">Jika diaktifkan, tahun ajaran aktif sebelumnya akan otomatis dinonaktifkan.</div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            <a href="{{ route($prefix . '.tahun-ajaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection