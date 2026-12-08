@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')
@section('page-title', 'Ringkasan Keuangan Pendidikan Anak')

@section('breadcrumb')
    <li class="breadcrumb-item">Portal Orang Tua</li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-warning h-100">
            <div class="small text-muted fw-semibold">Sisa Tagihan Aktif</div>
            <h4 class="fw-bold text-warning mb-0 mt-1">{{ format_rupiah($totalTagihanAktif) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 border-success h-100">
            <div class="small text-muted fw-semibold">Total Sudah Dibayarkan</div>
            <h4 class="fw-bold text-success mb-0 mt-1">{{ format_rupiah($totalSudahDibayar) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-sp p-3 border-start border-4 {{ $jumlahMenunggak > 0 ? 'border-danger' : 'border-primary' }} h-100">
            <div class="small text-muted fw-semibold">Status Keterlambatan</div>
            <h4 class="fw-bold {{ $jumlahMenunggak > 0 ? 'text-danger' : 'text-primary' }} mb-0 mt-1">
                {{ $jumlahMenunggak > 0 ? $jumlahMenunggak . ' Tagihan Menunggak' : 'Aman / Tepat Waktu' }}
            </h4>
        </div>
    </div>
</div>

@forelse($daftarAnak as $anak)
<div class="card card-sp p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3 pb-2 border-bottom">
        <div>
            <h5 class="fw-bold mb-0">{{ $anak->nama }}</h5>
            <small class="text-muted">NIS: {{ $anak->nis }} | Kelas: <strong>{{ $anak->kelas->nama_kelas ?? '-' }}</strong></small>
        </div>
        <a href="{{ route('orangtua.tagihan.index') }}" class="btn btn-sp-teal btn-sm">
            <i class="fa-solid fa-credit-card me-1"></i> Bayar / Konfirmasi Transfer
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp mb-0">
            <thead>
                <tr>
                    <th>Jenis Biaya</th>
                    <th>Periode</th>
                    <th>Jatuh Tempo</th>
                    <th>Nominal</th>
                    <th>Sisa Tagihan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anak->tagihan->take(6) as $t)
                @php $sisa = max(0, $t->jumlah - ($t->total_terbayar ?? 0)); @endphp
                <tr>
                    <td class="fw-semibold">{{ $t->jenisBiaya->nama ?? '-' }}</td>
                    <td>{{ $t->bulan ? \Carbon\Carbon::create()->month($t->bulan)->translatedFormat('F') . ' ' . $t->tahun : $t->tahun }}</td>
                    <td class="small">{{ format_tanggal($t->jatuh_tempo) }}</td>
                    <td>{{ format_rupiah($t->jumlah) }}</td>
                    <td class="fw-bold {{ $sisa > 0 ? 'text-danger' : 'text-success' }}">{{ format_rupiah($sisa) }}</td>
                    <td>
                        @if($t->status === 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($t->status === 'cicilan')
                            <span class="badge bg-warning text-dark">Cicilan</span>
                        @else
                            <span class="badge bg-danger">Belum Lunas</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada tagihan tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@empty
<div class="card card-sp p-5 text-center text-muted">
    <i class="fa-solid fa-child-reaching fs-1 mb-3 text-secondary"></i>
    <h5>Data Siswa Belum Terhubung</h5>
    <p class="small mb-0">Akun Anda belum ditautkan ke data siswa. Silakan hubungi bagian Tata Usaha atau Bendahara sekolah.</p>
</div>
@endforelse
@endsection