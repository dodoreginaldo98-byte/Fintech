<?php

namespace App\Http\Controllers;

use App\Models\BuktiTransaksi;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $daftarBukti = BuktiTransaksi::with(['transaksiKeuangan.posAnggaran'])
            ->when($cari, function ($q) use ($cari) {
                $q->where('nama_file', 'like', "%{$cari}%")
                  ->orWhereHas('transaksiKeuangan', function ($sub) use ($cari) {
                      $sub->where('kode', 'like', "%{$cari}%")
                          ->orWhere('keterangan', 'like', "%{$cari}%");
                  });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.bukti.index', compact('daftarBukti', 'cari'));
    }

    public function store(Request $request, TransaksiKeuangan $transaksi)
    {
        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Pilih file bukti terlebih dahulu.',
            'bukti.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
            'bukti.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        $file = $request->file('bukti');
        $path = $file->store('bukti', 'public');

        BuktiTransaksi::create([
            'transaksi_keuangan_id' => $transaksi->id,
            'nama_file'             => $file->getClientOriginalName(),
            'path'                  => $path,
            'tipe_file'             => $file->getClientMimeType(),
            'ukuran'                => $file->getSize(),
        ]);

        return back()->with('sukses', 'File bukti transaksi berhasil diunggah.');
    }

    public function download(BuktiTransaksi $bukti)
    {
        if (!Storage::disk('public')->exists($bukti->path)) {
            return back()->with('error', 'File tidak ditemukan di server.');
        }

        return Storage::disk('public')->download($bukti->path, $bukti->nama_file);
    }

    public function destroy(BuktiTransaksi $bukti)
    {
        Storage::disk('public')->delete($bukti->path);
        $bukti->delete();

        return back()->with('sukses', 'File bukti transaksi berhasil dihapus.');
    }
}