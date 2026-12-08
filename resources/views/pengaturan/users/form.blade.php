@extends('layouts.app')

@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-title', isset($user) ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna')

@section('breadcrumb')
    <li class="breadcrumb-item">Pengaturan Sistem</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Manajemen Pengguna</a></li>
    <li class="breadcrumb-item active">{{ isset($user) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="card card-sp p-4" style="max-width: 650px;">
    <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
        @csrf
        @if(isset($user)) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-7 mb-3">
                <label class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 mb-3">
                <label class="form-label fw-semibold">Hak Akses (Role) <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="bendahara" {{ old('role', $user->role ?? '') === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                    <option value="orangtua" {{ old('role', $user->role ?? '') === 'orangtua' ? 'selected' : '' }}>Orang Tua</option>
                    <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Kata Sandi {{ isset($user) ? '(Kosongkan jika tetap)' : '*' }}</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ isset($user) ? '' : 'required' }}>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Ulangi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan Akun</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection