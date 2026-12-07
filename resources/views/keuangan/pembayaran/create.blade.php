@extends('layouts.app')

@section('title', 'Catat Pembayaran Tunai')
@section('page-title', 'Catat Pembayaran Tunai')

@section('breadcrumb')
    <li class="breadcrumb-item">Tagihan & Pembayaran</li>
    <li class="breadcrumb-item"><a href="{{ route(auth()->user()->role . '.pembayaran.index') }}">Pembayaran</a></li>
    <li class="breadcrumb-item active">Catat Tunai</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4" style="max-width: 720px;">
    <form action="{{ route($prefix . '.pembayaran.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Tagihan Siswa (Belum Lunas) <span class="text-danger">*</span></label>
            <select name="tagihan_id" id="selectTagihan" class="form-select @error('tagihan_id') is-invalid @enderror" required>
                <option value="" data-sisa="0">-- Pilih Tagihan Siswa --</option>
                @foreach($daftarTagihan as $t)
                    @php
                        $sisa = max(0, $t->jumlah - ($t->total_terbayar ?? 0));
                    @endphp
                    <option value="{{ $t->id }}" data-sisa="{{ (int)$sisa }}" {{ old('tagihan_id', $tagihanIdTerpilih) == $t->id ? 'selected' : '' }}>
                        {{ $t->siswa->nis }} - {{ $t->siswa->nama }} ({{ $t->siswa->kelas->nama_kelas ?? '-' }}) | {{ $t->jenisBiaya->nama }} ({{ $t->periode }}) - Sisa: {{ format_rupiah($sisa) }}
                    </option>
                @endforeach
            </select>
            @error('tagihan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="jumlah_bayar" id="inputJumlahBayar" value="{{ old('jumlah_bayar') }}" class="form-control @error('jumlah_bayar') is-invalid @enderror" min="1000" required>
                <div class="form-text">Otomatis terisi sesuai sisa tagihan, dapat diubah jika bayar sebagian.</div>
                @error('jumlah_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tanggal Pembayaran <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" class="form-control @error('tanggal_bayar') is-invalid @enderror" required>
                @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Catatan / Nomor Referensi (Opsional)</label>
            <input type="text" name="kode_referensi" value="{{ old('kode_referensi') }}" class="form-control" placeholder="Misal: Tunai di loket TU">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-check-circle me-1"></i> Simpan Pembayaran</button>
            <a href="{{ route($prefix . '.pembayaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectTagihan = document.getElementById('selectTagihan');
        const inputJumlah   = document.getElementById('inputJumlahBayar');

        function isiNominalSisa() {
            const selectedOption = selectTagihan.options[selectTagihan.selectedIndex];
            const sisa = selectedOption ? selectedOption.getAttribute('data-sisa') : 0;
            if (sisa && parseInt(sisa) > 0) {
                inputJumlah.value = sisa;
            }
        }

        selectTagihan.addEventListener('change', isiNominalSisa);
        if (!inputJumlah.value && selectTagihan.value) {
            isiNominalSisa();
        }
    });
</script>
@endpush