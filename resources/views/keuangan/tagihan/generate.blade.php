@extends('layouts.app')

@section('title', 'Generate Tagihan Massal')
@section('page-title', 'Generate Tagihan Massal')

@section('breadcrumb')
    <li class="breadcrumb-item">Tagihan & Pembayaran</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.tagihan.index') }}">Tagihan Siswa</a></li>
    <li class="breadcrumb-item active">Generate Massal</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 700px;">
    <div class="alert alert-info small border-0 mb-4">
        <i class="fa-solid fa-circle-info me-1"></i>
        Sistem hanya membuat tagihan untuk siswa yang berstatus <strong>Aktif</strong>. Jika siswa sudah memiliki tagihan dengan jenis biaya dan periode yang sama, data otomatis dilewati agar tidak duplikat.
    </div>

    <form action="{{ route($prefix . '.tagihan.generate.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                <select name="tahun_ajaran_id" class="form-select @error('tahun_ajaran_id') is-invalid @enderror" required>
                    @foreach($tahunAjaran as $ta)
                        <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->nama }} {{ $ta->aktif ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Target Kelas</label>
                <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                    <option value="">-- Semua Kelas (Seluruh Siswa Aktif) --</option>
                    @foreach($daftarKelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                        </option>
                    @endforeach
                </select>
                @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Biaya <span class="text-danger">*</span></label>
            <select name="jenis_biaya_id" class="form-select @error('jenis_biaya_id') is-invalid @enderror" required>
                <option value="">-- Pilih Jenis Biaya --</option>
                @foreach($jenisBiaya as $jb)
                    <option value="{{ $jb->id }}" {{ old('jenis_biaya_id') == $jb->id ? 'selected' : '' }}>
                        {{ $jb->nama }} — {{ format_rupiah($jb->nominal) }} ({{ ucfirst($jb->tipe) }})
                    </option>
                @endforeach
            </select>
            @error('jenis_biaya_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Periode Tagihan <span class="text-danger">*</span></label>
                <input type="text" name="periode" value="{{ old('periode', date('Y-m')) }}" class="form-control @error('periode') is-invalid @enderror" placeholder="Contoh: 2026-12 atau 2026/2027" required>
                <div class="form-text">Gunakan format YYYY-MM untuk bulanan (mis. 2026-12).</div>
                @error('periode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                <input type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo', date('Y-m-10')) }}" class="form-control @error('jatuh_tempo') is-invalid @enderror" required>
                @error('jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Proses Generate Tagihan</button>
            <a href="{{ route($prefix . '.tagihan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection