@extends('layouts.app')

@section('title', 'Tagihan & Pembayaran')
@section('page-title', 'Daftar Tagihan & Konfirmasi Transfer')

@section('breadcrumb')
    <li class="breadcrumb-item">Portal Orang Tua</li>
    <li class="breadcrumb-item active">Tagihan & Bayar</li>
@endsection

@section('content')
<div class="card card-sp p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Tagihan</th>
                    <th>Jatuh Tempo</th>
                    <th>Total Tagihan</th>
                    <th>Sisa Tagihan</th>
                    <th>Status</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarTagihan as $t)
                @php $sisa = max(0, $t->jumlah - ($t->total_terbayar ?? 0)); @endphp
                <tr>
                    <td>
                        <div class="fw-bold">{{ $t->siswa->nama }}</div>
                        <small class="text-muted">{{ $t->siswa->kelas->nama_kelas ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $t->jenisBiaya->nama ?? '-' }}</div>
                        <small class="text-muted">{{ $t->bulan ? \Carbon\Carbon::create()->month($t->bulan)->translatedFormat('F') . ' ' . $t->tahun : $t->tahun }}</small>
                    </td>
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
                    <td class="text-center">
                        @if($sisa > 0)
                            <button type="button" class="btn btn-sp-teal btn-sm" data-bs-toggle="modal" data-bs-target="#modalBayar{{ $t->id }}">
                                <i class="fa-solid fa-upload me-1"></i> Konfirmasi Bayar
                            </button>

                            <!-- Modal Upload Bukti Transfer -->
                            <div class="modal fade text-start" id="modalBayar{{ $t->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('orangtua.tagihan.bayar', $t) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Konfirmasi Transfer Pembayaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info small py-2">
                                                Tagihan: <strong>{{ $t->jenisBiaya->nama }}</strong> ({{ $t->siswa->nama }})<br>
                                                Sisa Tagihan: <strong>{{ format_rupiah($sisa) }}</strong>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nominal Transfer (Rp) <span class="text-danger">*</span></label>
                                                <input type="number" name="jumlah_bayar" value="{{ (int) $sisa }}" max="{{ (int) $sisa }}" min="1000" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Unggah Bukti Transfer (JPG/PNG/PDF, maks 2 MB) <span class="text-danger">*</span></label>
                                                <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" class="form-control" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold">Catatan (Opsional)</label>
                                                <input type="text" name="catatan" class="form-control" placeholder="Misal: Transfer via BSI a.n. Budi Santoso">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sp-teal">Kirim Bukti Pembayaran</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <span class="text-muted small"><i class="fa-solid fa-check-circle text-success"></i> Terbayar</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada data tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $daftarTagihan->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection