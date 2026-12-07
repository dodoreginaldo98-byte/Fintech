@extends('layouts.app')

@section('title', isset($siswa) ? 'Edit Data Siswa' : 'Tambah Data Siswa')
@section('page-title', isset($siswa) ? 'Edit Data Siswa' : 'Tambah Data Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.siswa.index') }}">Data Siswa</a></li>
    <li class="breadcrumb-item active">{{ isset($siswa) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 800px;">
    <form action="{{ isset($siswa) ? route($prefix . '.siswa.update', $siswa) : route($prefix . '.siswa.store') }}" method="POST">
        @csrf
        @if(isset($siswa)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">NIS <span class="text-danger">*</span></label>
                <input type="text" name="nis" value="{{ old('nis', $siswa->nis ?? '') }}" class="form-control @error('nis') is-invalid @enderror" placeholder="2026001" required>
                @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label fw-semibold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $siswa->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama lengkap siswa" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
                @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($daftarKelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id ?? '') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', isset($siswa) ? $siswa->tanggal_masuk->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('tanggal_masuk') is-invalid @enderror" required>
                @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Akun Orang Tua / Wali (Opsional)</label>
                <select name="orang_tua_id" class="form-select @error('orang_tua_id') is-invalid @enderror">
                    <option value="">-- Tidak Terhubung --</option>
                    @foreach($daftarOrangTua as $ortu)
                        <option value="{{ $ortu->id }}" {{ old('orang_tua_id', $siswa->orang_tua_id ?? '') == $ortu->id ? 'selected' : '' }}>
                            {{ $ortu->name }} ({{ $ortu->email }})
                        </option>
                    @endforeach
                </select>
                @error('orang_tua_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp ?? '') }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="0812...">
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Status Siswa <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="aktif" {{ old('status', $siswa->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="lulus" {{ old('status', $siswa->status ?? '') == 'lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="keluar" {{ old('status', $siswa->status ?? '') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            <a href="{{ route($prefix . '.siswa.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection