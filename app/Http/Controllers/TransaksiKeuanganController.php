<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransaksiKeuanganRequest;
use App\Models\BuktiTransaksi;
use App\Models\PosAnggaran;
use App\Models\TahunAjaran;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransaksiKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $cari         = $request->query('cari');
        $jenis        = $request->query('jenis');
        $posId        = $request->query('pos_anggaran_id');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalAkhir = $request->query('tanggal_akhir');

        $transaksi = TransaksiKeuangan::with(['posAnggaran', 'pembuat'])
            ->withCount('buktiTransaksi')
            ->when($cari, function ($q) use ($cari) {
                $q->where('kode', 'like', "%{$cari}%")
                  ->orWhere('keterangan', 'like', "%{$cari}%");
            })
            ->when($jenis, fn ($q) => $q->where('jenis', $jenis))
            ->when($posId, fn ($q) => $q->where('pos_anggaran_id', $posId))
            ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal', '>=', $tanggalMulai))
            ->when($tanggalAkhir, fn ($q) => $q->whereDate('tanggal', '<=', $tanggalAkhir))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $daftarPos = PosAnggaran::orderBy('kode')->get();

        return view('keuangan.transaksi.index', compact(
            'transaksi', 'daftarPos', 'cari', 'jenis', 'posId', 'tanggalMulai', 'tanggalAkhir'
        ));
    }

    public function create()
    {
        $daftarPos         = PosAnggaran::orderBy('tipe')->orderBy('kode')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();

        return view('keuangan.transaksi.form', compact('daftarPos', 'daftarTahunAjaran'));
    }

    public function store(TransaksiKeuanganRequest $request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $transaksi = TransaksiKeuangan::create([
                'kode'            => 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'tanggal'         => $data['tanggal'],
                'jenis'           => $data['jenis'],
                'pos_anggaran_id' => $data['pos_anggaran_id'],
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                'jumlah'          => $data['jumlah'],
                'keterangan'      => $data['keterangan'],
                'dibuat_oleh'     => auth()->id(),
            ]);

            // Simpan file bukti jika diunggah
            if ($request->hasFile('bukti')) {
                $file = $request->file('bukti');
                $path = $file->store('bukti', 'public');

                BuktiTransaksi::create([
                    'transaksi_keuangan_id' => $transaksi->id,
                    'nama_file'             => $file->getClientOriginalName(),
                    'path'                  => $path,
                    'tipe_file'             => $file->getClientMimeType(),
                    'ukuran'                => $file->getSize(),
                ]);
            }
        });

        return redirect()->route(auth()->user()->role . '.transaksi.index')
            ->with('sukses', 'Transaksi keuangan berhasil dicatat.');
    }

    public function show(TransaksiKeuangan $transaksi)
    {
        $transaksi->load(['posAnggaran', 'tahunAjaran', 'pembuat', 'pembayaran.tagihan.siswa', 'buktiTransaksi']);
        return view('keuangan.transaksi.show', compact('transaksi'));
    }

    public function edit(TransaksiKeuangan $transaksi)
    {
        if ($transaksi->pembayaran_id) {
            return back()->with('error', 'Transaksi otomatis dari pembayaran siswa tidak dapat diedit secara manual.');
        }

        $daftarPos         = PosAnggaran::orderBy('tipe')->orderBy('kode')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();

        return view('keuangan.transaksi.form', compact('transaksi', 'daftarPos', 'daftarTahunAjaran'));
    }

    public function update(TransaksiKeuanganRequest $request, TransaksiKeuangan $transaksi)
    {
        if ($transaksi->pembayaran_id) {
            return back()->with('error', 'Transaksi otomatis dari pembayaran siswa tidak dapat diedit.');
        }

        DB::transaction(function () use ($request, $transaksi) {
            $data = $request->validated();

            $transaksi->update([
                'tanggal'         => $data['tanggal'],
                'jenis'           => $data['jenis'],
                'pos_anggaran_id' => $data['pos_anggaran_id'],
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                'jumlah'          => $data['jumlah'],
                'keterangan'      => $data['keterangan'],
            ]);

            if ($request->hasFile('bukti')) {
                $file = $request->file('bukti');
                $path = $file->store('bukti', 'public');

                BuktiTransaksi::create([
                    'transaksi_keuangan_id' => $transaksi->id,
                    'nama_file'             => $file->getClientOriginalName(),
                    'path'                  => $path,
                    'tipe_file'             => $file->getClientMimeType(),
                    'ukuran'                => $file->getSize(),
                ]);
            }
        });

        return redirect()->route(auth()->user()->role . '.transaksi.index')
            ->with('sukses', 'Transaksi keuangan berhasil diperbarui.');
    }

    public function destroy(TransaksiKeuangan $transaksi)
    {
        if ($transaksi->pembayaran_id) {
            return back()->with('error', 'Transaksi yang berasal dari pembayaran siswa tidak boleh dihapus langsung.');
        }

        foreach ($transaksi->buktiTransaksi as $bukti) {
            Storage::disk('public')->delete($bukti->path);
        }

        $transaksi->delete();

        return redirect()->route(auth()->user()->role . '.transaksi.index')
            ->with('sukses', 'Transaksi keuangan berhasil dihapus.');
    }
}