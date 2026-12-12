@extends('layouts.app')

@section('title', 'Daftar Tunggakan')
@section('page-title', 'Monitoring Tunggakan Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Tagihan & Pembayaran</li>
    <li class="breadcrumb-item active">Tunggakan</li>
@endsection

@section('content')
@php $prefix = auth()->user()->role; @endphp

<div class="card card-sp p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
        <form action="{{ route($prefix . '.tunggakan.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" style="width: 230px;" placeholder="Cari nama siswa atau NIS...">
            <select name="kelas_id" class="form-select" style="width: 170px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sp-teal"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            @if($cari || $kelasId)
                <a href="{{ route($prefix . '.tunggakan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-sp">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Rincian Tagihan Menunggak</th>
                    <th>Umur Tunggakan</th>
                    <th>Total Tunggakan</th>
                    <th width="210" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswaMenunggak as $siswa)
                @php
                    $nomorWa = $siswa->orangTua->no_hp
                        ?? $siswa->no_hp
                        ?? $siswa->no_hp_ortu
                        ?? $siswa->telepon_ortu
                        ?? null;

                    $namaSekolah = $sekolah->nama_sekolah ?? 'Sekolah SPPedia';
                    $portalUrl   = url('/login');
                    $rincianTeks = $siswa->tagihan->map(fn($t) => "- {$t->jenisBiaya->nama} ({$t->periode}): " . format_rupiah($t->jumlah - ($t->total_terbayar ?? 0)))->implode("\n");

                    $pesanWa = "Assalamu'alaikum Wr. Wb.\n"
                             . "Yth. Bapak/Ibu Orang Tua/Wali dari *{$siswa->nama}* (NIS: {$siswa->nis} | Kelas {$siswa->kelas->nama_kelas}),\n\n"
                             . "Kami dari bagian keuangan *{$namaSekolah}* mengingatkan bahwa terdapat tagihan sekolah yang telah melewati jatuh tempo:\n"
                             . "{$rincianTeks}\n\n"
                             . "*Total Tunggakan: " . format_rupiah($siswa->total_tunggakan) . "*\n\n"
                             . "Untuk melihat rincian tagihan, mengunggah bukti transfer pembayaran, serta mengunduh kwitansi resmi, silakan masuk ke *Portal Orang Tua {$namaSekolah}* melalui tautan berikut:\n"
                             . "👉 {$portalUrl}\n\n"
                             . "Terima kasih atas perhatian dan kerja sama Bapak/Ibu.";
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $siswa->nis }}</td>
                    <td>
                        <div class="fw-bold">{{ $siswa->nama }}</div>
                        <small class="{{ $nomorWa ? 'text-success fw-semibold' : 'text-muted' }}">
                            <i class="fa-brands fa-whatsapp me-1"></i>HP: {{ $nomorWa ?? '-' }}
                        </small>
                    </td>
                    <td><span class="badge bg-info text-dark">{{ $siswa->kelas->nama_kelas ?? '-' }}</span></td>
                    <td>
                        <ul class="mb-0 ps-3 small">
                            @foreach($siswa->tagihan as $t)
                                <li>{{ $t->jenisBiaya->nama }} ({{ $t->periode }}) — <strong>{{ format_rupiah($t->jumlah - ($t->total_terbayar ?? 0)) }}</strong></li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <span class="badge bg-danger">{{ $siswa->umur_hari }} Hari</span>
                    </td>
                    <td class="fw-bold text-danger">{{ format_rupiah($siswa->total_tunggakan) }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            @if($nomorWa)
                                <form action="{{ route($prefix . '.tunggakan.kirim-wa', $siswa->id) }}" method="POST" target="_blank" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Kirim Pengingat langsung ke WA Orang Tua">
                                        <i class="fa-brands fa-whatsapp me-1"></i> Kirim WA
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-secondary btn-sm" disabled title="Nomor WA orang tua belum diisi di Data Siswa">
                                    <i class="fa-brands fa-whatsapp me-1"></i> No. HP Kosong
                                </button>
                            @endif

                            <button type="button"
                                class="btn btn-outline-success btn-sm btn-pengingat"
                                title="Lihat & Salin Draf Pesan"
                                data-siswa="{{ $siswa->nama }}"
                                data-hp="{{ $nomorWa ?? 'Belum diisi' }}"
                                data-pesan="{{ $pesanWa }}">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada siswa yang menunggak saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $siswaMenunggak->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Pratinjau & Salin Pesan WhatsApp -->
<div class="modal fade" id="modalPengingatWa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fa-brands fa-whatsapp me-2"></i>Pratinjau Pesan Pengingat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">
                    Tujuan: <strong id="waNamaSiswa"></strong> (<span id="waNomorHp"></span>)
                </p>
                <textarea id="waTeksPesan" class="form-control bg-light" rows="10" readonly></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="btnSalinWa">
                    <i class="fa-regular fa-copy me-1"></i> Salin Pesan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalWa  = new bootstrap.Modal(document.getElementById('modalPengingatWa'));
        const waNama   = document.getElementById('waNamaSiswa');
        const waNomor  = document.getElementById('waNomorHp');
        const waTeks   = document.getElementById('waTeksPesan');
        const btnSalin = document.getElementById('btnSalinWa');

        document.querySelectorAll('.btn-pengingat').forEach(btn => {
            btn.addEventListener('click', function () {
                waNama.textContent  = this.dataset.siswa;
                waNomor.textContent = this.dataset.hp;
                waTeks.value        = this.dataset.pesan;
                modalWa.show();
            });
        });

        btnSalin.addEventListener('click', function () {
            waTeks.select();
            navigator.clipboard.writeText(waTeks.value).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Pesan Disalin!',
                    text: 'Teks pengingat WhatsApp beserta tautan Portal Orang Tua siap dikirim.',
                    timer: 1800,
                    showConfirmButton: false
                });
            });
        });
    });
</script>
@endpush