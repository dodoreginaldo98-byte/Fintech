@extends('layouts.app')

@section('title', isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas')
@section('page-title', isset($kelas) ? 'Edit Data Kelas' : 'Tambah Data Kelas')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.kelas.index') }}">Data Kelas</a></li>
    <li class="breadcrumb-item active">{{ isset($kelas) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 600px;">
    <form action="{{ isset($kelas) ? route($prefix . '.kelas.update', $kelas) : route($prefix . '.kelas.store') }}" method="POST">
        @csrf
        @if(isset($kelas)) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Tingkat <span class="text-danger">*</span></label>
            <input type="text" name="tingkat" value="{{ old('tingkat', $kelas->tingkat ?? '') }}" class="form-control @error('tingkat') is-invalid @enderror" placeholder="Contoh: VII, VIII, IX atau X, XI, XII" required>
            @error('tingkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
            <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" class="form-control @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: VII-A atau X IPA 1" required>
            @error('nama_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            <a href="{{ route($prefix . '.kelas.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection