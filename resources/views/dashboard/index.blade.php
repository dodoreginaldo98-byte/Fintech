@extends('layouts.app')

@section('title', 'Dashboard Keuangan')
@section('page-title', 'Dashboard Ringkasan Keuangan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">SPPedia</a></li>
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<!-- 4 Kartu Ringkasan Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card card-sp p-3 border-start border-4 border-success h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-semibold">Pemasukan Bulan Ini</div>
                    <h4 class="fw-bold mt-1 mb-0 text-success">{{ format_rupiah($ringkasan['pemasukan_bulan_ini']) }}</h4>
                </div>
                <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-arrow-trend-up fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card card-sp p-3 border-start border-4 border-warning h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-semibold">Pengeluaran Bulan Ini</div>
                    <h4 class="fw-bold mt-1 mb-0 text-warning">{{ format_rupiah($ringkasan['pengeluaran_bulan_ini']) }}</h4>
                </div>
                <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-arrow-trend-down fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card card-sp p-3 border-start border-4 border-primary h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-semibold">Saldo Kas Saat Ini</div>
                    <h4 class="fw-bold mt-1 mb-0 text-primary">{{ format_rupiah($ringkasan['saldo_kas']) }}</h4>
                </div>
                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-vault fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card card-sp p-3 border-start border-4 border-danger h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-semibold">Total Tunggakan Siswa</div>
                    <h4 class="fw-bold mt-1 mb-0 text-danger">{{ format_rupiah($ringkasan['total_tunggakan']) }}</h4>
                </div>
                <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-circle-exclamation fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Arus Kas 6 Bulan & Progress Serapan Anggaran -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card card-sp p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pemasukan vs Pengeluaran (6 Bulan Terakhir)</h5>
                <span class="badge bg-light text-dark border">Arus Kas</span>
            </div>
            <div style="height: 290px;">
                <canvas id="chartArusKas6Bulan"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-sp p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Serapan Anggaran Belanja</h5>
                <a href="{{ route($prefix . '.monitoring.index') }}" class="small text-decoration-none fw-semibold">Lihat Detail &rarr;</a>
            </div>

            @forelse($realisasiAnggaran as $pos)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-bold text-dark">{{ $pos->nama_pos }}</span>
                        <span class="fw-bold text-{{ $pos->warna }}">{{ $pos->persen }}%</span>
                    </div>
                    <div class="progress" style="height: 9px;">
                        <div class="progress-bar bg-{{ $pos->warna }}" role="progressbar" style="width: {{ min(100, $pos->persen) }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                        <span>Realisasi: {{ format_rupiah($pos->realisasi) }}</span>
                        <span>Pagu: {{ format_rupiah($pos->anggaran) }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5 small">
                    Belum ada data rencana anggaran pada tahun ajaran aktif.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Tabel Tunggakan Terbesar -->
<div class="card card-sp p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Siswa dengan Tunggakan Terbesar</h5>
        <a href="{{ route($prefix . '.tunggakan.index') }}" class="btn btn-outline-danger btn-sm">
            Lihat Semua Tunggakan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp mb-0">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jumlah Tagihan</th>
                    <th>Total Tunggakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tunggakanTerbesar as $index => $siswa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $siswa->nis }}</td>
                    <td class="fw-bold">{{ $siswa->nama }}</td>
                    <td><span class="badge bg-info text-dark">{{ $siswa->kelas->nama_kelas ?? '-' }}</span></td>
                    <td>{{ $siswa->jumlah_item }} Tagihan</td>
                    <td class="fw-bold text-danger">{{ format_rupiah($siswa->total_tunggakan) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada siswa yang menunggak saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('chartArusKas6Bulan');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labelBulan) !!},
                datasets: [
                    {
                        label: 'Pemasukan (Rp)',
                        data: {!! json_encode($dataPemasukan) !!},
                        backgroundColor: 'rgba(25, 135, 84, 0.8)',
                        borderRadius: 6
                    },
                    {
                        label: 'Pengeluaran (Rp)',
                        data: {!! json_encode($dataPengeluaran) !!},
                        backgroundColor: 'rgba(220, 53, 69, 0.8)',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush