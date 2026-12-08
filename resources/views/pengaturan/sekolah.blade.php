@extends('layouts.app')

@section('title', 'Profil Sekolah')
@section('page-title', 'Profil & Kop Laporan Sekolah')

@section('breadcrumb')
    <li class="breadcrumb-item">Pengaturan Sistem</li>
    <li class="breadcrumb-item active">Profil Sekolah</li>
@endsection

@section('content')
<div class="card card-sp p-4" style="max-width: 780px;">
    <form action="{{ route('admin.sekolah.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-7 mb-3">
                <label class="form-label fw-semibold">Nama Resmi Sekolah <span class="text-danger">*</span></label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" class="form-control @error('nama_sekolah') is-invalid @enderror" required>
                @error('nama_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 mb-3">
                <label class="form-label fw-semibold">Nama Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $sekolah->kepala_sekolah) }}" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat Lengkap Sekolah <span class="text-danger">*</span></label>
            <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $sekolah->alamat) }}</textarea>
            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $sekolah->telepon) }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Email Sekolah</label>
                <input type="email" name="email" value="{{ old('email', $sekolah->email) }}" class="form-control">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Logo Kop Surat Sekolah (JPG/PNG maks 2 MB)</label>
            <input type="file" name="logo" accept=".jpg,.jpeg,.png" class="form-control @error('logo') is-invalid @enderror">
            @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if($sekolah->logo)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="Logo Sekolah" style="height: 60px;" class="border rounded p-1">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan Pengaturan Sekolah</button>
    </form>
</div>
@endsection