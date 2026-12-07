@extends('layouts.app')

@section('title', isset($anggaran) ? 'Edit Rencana Anggaran' : 'Tambah Rencana Anggaran')
@section('page-title', isset($anggaran) ? 'Edit Rencana Anggaran' : 'Tambah Rencana Anggaran')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.anggaran.index') }}">Rencana Anggaran</a></li>
    <li class="breadcrumb-item active">{{ isset($anggaran) ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 680px;">
    <form action="{{ isset($anggaran) ? route($prefix . '.anggaran.update', $anggaran) : route($prefix . '.anggaran.store') }}" method="POST">
        @csrf
        @if(isset($anggaran)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-5 mb-3">
                <label class="form-label fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                <select name="tahun_ajaran_id" class="form-select @error('tahun_ajaran_id') is-invalid @enderror" required>
                    @foreach($daftarTahunAjaran as $ta)
                        <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $anggaran->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->nama }} {{ $ta->aktif ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-7 mb-3">
                <label class="form-label fw-semibold">Pos Anggaran <span class="text-danger">*</span></label>
                <select name="pos_anggaran_id" class="form-select @error('pos_anggaran_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Pos Anggaran --</option>
                    @foreach($daftarPos as $pos)
                        <option value="{{ $pos->id }}" {{ old('pos_anggaran_id', $anggaran->pos_anggaran_id ?? '') == $pos->id ? 'selected' : '' }}>
                            [{{ $pos->kode }}] {{ $pos->nama }} ({{ ucfirst($pos->tipe) }})
                        </option>
                    @endforeach
                </select>
                @error('pos_anggaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah Pagu Anggaran (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="jumlah_anggaran" value="{{ old('jumlah_anggaran', isset($anggaran) ? (int)$anggaran->jumlah_anggaran : '') }}" class="form-control @error('jumlah_anggaran') is-invalid @enderror" min="0" placeholder="15000000" required>
            @error('jumlah_anggaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Keterangan / Rincian Alokasi</label>
            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" placeholder="Catatan penggunaan pagu anggaran...">{{ old('keterangan', $anggaran->keterangan ?? '') }}</textarea>
            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            <a href="{{ route($prefix . '.anggaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection