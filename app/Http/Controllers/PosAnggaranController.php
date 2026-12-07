<?php

namespace App\Http\Controllers;

use App\Http\Requests\PosAnggaranRequest;
use App\Models\PosAnggaran;
use Illuminate\Http\Request;

class PosAnggaranController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');
        $tipe = $request->query('tipe');

        $posAnggaran = PosAnggaran::when($cari, function ($q) use ($cari) {
                $q->where('kode', 'like', "%{$cari}%")
                  ->orWhere('nama', 'like', "%{$cari}%");
            })
            ->when($tipe, fn ($q) => $q->where('tipe', $tipe))
            ->orderBy('tipe')
            ->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.pos-anggaran.index', compact('posAnggaran', 'cari', 'tipe'));
    }

    public function create()
    {
        return view('keuangan.pos-anggaran.form');
    }

    public function store(PosAnggaranRequest $request)
    {
        PosAnggaran::create($request->validated());

        return redirect()->route(auth()->user()->role . '.pos-anggaran.index')
            ->with('sukses', 'Pos anggaran berhasil ditambahkan.');
    }

    public function edit(PosAnggaran $posAnggaran)
    {
        return view('keuangan.pos-anggaran.form', compact('posAnggaran'));
    }

    public function update(PosAnggaranRequest $request, PosAnggaran $posAnggaran)
    {
        $posAnggaran->update($request->validated());

        return redirect()->route(auth()->user()->role . '.pos-anggaran.index')
            ->with('sukses', 'Pos anggaran berhasil diperbarui.');
    }

    public function destroy(PosAnggaran $posAnggaran)
    {
        if ($posAnggaran->anggaran()->exists() || $posAnggaran->transaksiKeuangan()->exists()) {
            return back()->with('error', 'Pos anggaran tidak dapat dihapus karena sudah memiliki data anggaran atau transaksi.');
        }

        $posAnggaran->delete();

        return redirect()->route(auth()->user()->role . '.pos-anggaran.index')
            ->with('sukses', 'Pos anggaran berhasil dihapus.');
    }
}