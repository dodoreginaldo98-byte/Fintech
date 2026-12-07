@extends('layouts.app')

@section('title', 'Monitoring Realisasi Anggaran')
@section('page-title', 'Monitoring Realisasi vs Anggaran')

@section('breadcrumb')
    <li class="breadcrumb-item">Anggaran & Keuangan</li>
    <li class="breadcrumb-item active">Monitoring Realisasi</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <form action="{{ route($prefix . '.monitoring.index') }}" method="GET" class="d-flex gap-2">
            <select name="tahun_ajaran_id" class="form-select" style="width: 220px;" onchange="this.form.submit()">
                @foreach($daftarTahunAjaran as $ta)
                    <option value="{{ $ta->id }}" {{ ($tahunAjaran?->id == $ta->id) ? 'selected' : '' }}>
                        Tahun Ajaran {{ $ta->nama }} {{ $ta->aktif ? '(Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </form>
        <div class="small text-muted">
            <span class="badge bg-success me-1">Aman (&lt;80%)</span>
            <span class="badge bg-warning text-dark me-1">Hampir Habis (80–100%)</span>
            <span class="badge bg-danger">Melebihi (&gt;100%)</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pos Anggaran</th>
                    <th>Tipe</th>
                    <th>Pagu Anggaran</th>
                    <th>Realisasi</th>
                    <th>Sisa Anggaran</th>
                    <th width="200">Serapan (%)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $row)
                <tr>
                    <td class="fw-bold">{{ $row->kode }}</td>
                    <td class="fw-semibold">{{ $row->nama_pos }}</td>
                    <td class="text-capitalize small">{{ $row->tipe }}</td>
                    <td>{{ format_rupiah($row->anggaran) }}</td>
                    <td class="fw-bold">{{ format_rupiah($row->realisasi) }}</td>
                    <td class="{{ $row->sisa < 0 ? 'text-danger fw-bold' : 'text-success' }}">
                        {{ format_rupiah($row->sisa) }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-{{ $row->warna }}" role="progressbar" style="width: {{ min(100, $row->persen) }}%"></div>
                            </div>
                            <span class="small fw-bold">{{ $row->persen }}%</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-{{ $row->warna }} {{ $row->warna === 'warning' ? 'text-dark' : '' }}">
                            {{ $row->label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada data anggaran untuk tahun ajaran ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($pengeluaranItems->isNotEmpty())
<div class="card card-sp p-4">
    <h5 class="fw-bold mb-3">Grafik Perbandingan Pagu vs Realisasi Pengeluaran</h5>
    <div style="height: 320px;">
        <canvas id="chartRealisasi"></canvas>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if($pengeluaranItems->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('chartRealisasi');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($pengeluaranItems->pluck('nama_pos')) !!},
                datasets: [
                    {
                        label: 'Pagu Anggaran (Rp)',
                        data: {!! json_encode($pengeluaranItems->pluck('anggaran')) !!},
                        backgroundColor: 'rgba(0, 128, 143, 0.75)',
                        borderRadius: 6
                    },
                    {
                        label: 'Realisasi Belanja (Rp)',
                        data: {!! json_encode($pengeluaranItems->pluck('realisasi')) !!},
                        backgroundColor: 'rgba(220, 53, 69, 0.8)',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endpush