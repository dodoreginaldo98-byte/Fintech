@extends('layouts.app')

@section('title', 'Insight Keuangan')
@section('page-title', 'Insight & Rekomendasi Keuangan Sekolah')

@section('breadcrumb')
    <li class="breadcrumb-item">Laporan</li>
    <li class="breadcrumb-item active">Insight Keuangan</li>
@endsection

@section('content')
<div class="alert alert-light border shadow-sm d-flex align-items-center gap-3 mb-4">
    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 46px;">
        <i class="fa-solid fa-lightbulb fs-5"></i>
    </div>
    <div>
        <h6 class="fw-bold mb-1">Analisis Keuangan Otomatis (Rule-Based Decision Support)</h6>
        <p class="small text-muted mb-0">
            Sistem menganalisis laju realisasi anggaran, proyeksi pelunasan tagihan, serta tren tunggakan siswa pada Tahun Ajaran <strong>{{ $tahunAjaran->nama ?? '-' }}</strong> untuk membantu pengambilan keputusan pimpinan sekolah.
        </p>
    </div>
</div>

<div class="row g-4">
    @foreach($insights as $item)
    <div class="col-md-6">
        <div class="card card-sp p-4 border-top border-4 border-{{ $item['status'] }} h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <span class="badge bg-{{ $item['status'] }}-subtle text-{{ $item['status'] === 'warning' ? 'dark' : $item['status'] }} border border-{{ $item['status'] }}-subtle">
                        <i class="{{ $item['ikon'] }} me-1"></i> {{ $item['kategori'] }}
                    </span>
                    <span class="fw-bold fs-5 text-{{ $item['status'] === 'warning' ? 'dark' : $item['status'] }}">
                        {{ $item['nilai_utama'] }}
                    </span>
                </div>

                <h5 class="fw-bold text-dark mt-2">{{ $item['judul'] }}</h5>
                <p class="text-muted small mb-3">{{ $item['deskripsi'] }}</p>
            </div>

            <div class="p-3 rounded bg-light border-start border-3 border-{{ $item['status'] }} small">
                <strong class="d-block text-dark mb-1"><i class="fa-solid fa-clipboard-check me-1"></i> Rekomendasi Tindakan:</strong>
                <span class="text-secondary">{{ $item['rekomendasi'] }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection