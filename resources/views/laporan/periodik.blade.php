@extends('layouts.app')

@section('title', 'Laporan Periodik')
@section('page-title', 'Laporan Bulanan, Tahunan & Rekap Tunggakan')

@section('breadcrumb')
    <li class="breadcrumb-item">Laporan</li>
    <li class="breadcrumb-item active">Laporan Periodik</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4 mb-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-end gap-3">
        <form action="{{ route($prefix . '.laporan.periodik') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
            <div>
                <label class="form-label small fw-semibold mb-1">Jenis Laporan</label>
                <select name="mode" class="form-select" onchange="this.form.submit()">
                    <option value="bulanan" {{ $mode === 'bulanan' ? 'selected' : '' }}>Rekap Bulanan per Pos</option>
                    <option value="tahunan" {{ $mode === 'tahunan' ? 'selected' : '' }}>Rekap Tahun Ajaran per Pos</option>
                    <option value="tunggakan" {{ $mode === 'tunggakan' ? 'selected' : '' }}>Rekap Tunggakan Siswa</option>
                </select>
            </div>

            @if($mode === 'bulanan')
                <div>
                    <label class="form-label small fw-semibold mb-1">Bulan</label>
                    <select name="bulan" class="form-select">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ $tahun }}" class="form-control" style="width: 110px;">
                </div>
            @elseif($mode === 'tahunan')
                <div>
                    <label class="form-label small fw-semibold mb-1">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="form-select">
                        @foreach($daftarTahunAjaran as $ta)
                            <option value="{{ $ta->id }}" {{ $tahunAjaranId == $ta->id ? 'selected' : '' }}>
                                {{ $ta->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Tampilkan</button>
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route($prefix . '.laporan.periodik.pdf', request()->query()) }}" target="_blank" class="btn btn-danger">
                <i class="fa-solid fa-file-pdf me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route($prefix . '.laporan.periodik.excel', request()->query()) }}" class="btn btn-success">
                <i class="fa-solid fa-file-excel me-1"></i> Ekspor Excel
            </a>
        </div>
    </div>
</div>

<div class="card card-sp p-4">
    @if($mode === 'tunggakan')
        <h5 class="fw-bold mb-3">Rekapitulasi Tunggakan Siswa Aktif</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sp">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jumlah Tagihan</th>
                        <th class="text-end">Total Tunggakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapTunggakan as $idx => $s)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="fw-semibold">{{ $s->nis }}</td>
                        <td class="fw-bold">{{ $s->nama }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $s->tagihan->count() }} Tagihan</td>
                        <td class="text-end fw-bold text-danger">{{ format_rupiah($s->total_tunggakan) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada tunggakan siswa saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <h5 class="fw-bold mb-3">
            Rekapitulasi Keuangan per Pos Anggaran
            ({{ $mode === 'bulanan' ? \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') . ' ' . $tahun : 'Tahun Ajaran Terpilih' }})
        </h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sp">
                <thead>
                    <tr>
                        <th>Kode Pos</th>
                        <th>Nama Pos Anggaran</th>
                        <th>Tipe</th>
                        <th class="text-center">Jumlah Transaksi</th>
                        <th class="text-end">Total Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapPos as $row)
                    <tr>
                        <td class="fw-bold">{{ $row->kode }}</td>
                        <td class="fw-semibold">{{ $row->nama }}</td>
                        <td>
                            <span class="badge bg-{{ $row->tipe === 'pemasukan' ? 'success' : 'danger' }} text-capitalize">
                                {{ $row->tipe }}
                            </span>
                        </td>
                        <td class="text-center">{{ $row->jumlah_trx }}</td>
                        <td class="text-end fw-bold {{ $row->tipe === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                            {{ format_rupiah($row->total) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($rekapPos->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">TOTAL PEMASUKAN</td>
                        <td class="text-end text-success">{{ format_rupiah($totalMasuk) }}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end">TOTAL PENGELUARAN</td>
                        <td class="text-end text-danger">{{ format_rupiah($totalKeluar) }}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end">SURPLUS / DEFISIT</td>
                        <td class="text-end text-primary">{{ format_rupiah($totalMasuk - $totalKeluar) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    @endif
</div>
@endsection