<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnggaranRequest;
use App\Models\Anggaran;
use App\Models\PosAnggaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::aktif()->first() ?? TahunAjaran::latest()->first();
        $tahunAjaranId    = $request->query('tahun_ajaran_id', $tahunAjaranAktif?->id);
        $cari             = $request->query('cari');

        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();

        $anggaran = Anggaran::with(['posAnggaran', 'tahunAjaran'])
            ->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
            ->when($cari, function ($q) use ($cari) {
                $q->whereHas('posAnggaran', function ($sub) use ($cari) {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('kode', 'like', "%{$cari}%");
                });
            })
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.anggaran.index', compact('anggaran', 'daftarTahunAjaran', 'tahunAjaranId', 'cari'));
    }

    public function create()
    {
        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();
        $daftarPos         = PosAnggaran::orderBy('tipe')->orderBy('kode')->get();

        return view('keuangan.anggaran.form', compact('daftarTahunAjaran', 'daftarPos'));
    }

    public function store(AnggaranRequest $request)
    {
        Anggaran::create($request->validated());

        return redirect()->route(auth()->user()->role . '.anggaran.index')
            ->with('sukses', 'Rencana anggaran berhasil ditambahkan.');
    }

    public function edit(Anggaran $anggaran)
    {
        $daftarTahunAjaran = TahunAjaran::orderByDesc('aktif')->orderByDesc('nama')->get();
        $daftarPos         = PosAnggaran::orderBy('tipe')->orderBy('kode')->get();

        return view('keuangan.anggaran.form', compact('anggaran', 'daftarTahunAjaran', 'daftarPos'));
    }

    public function update(AnggaranRequest $request, Anggaran $anggaran)
    {
        $anggaran->update($request->validated());

        return redirect()->route(auth()->user()->role . '.anggaran.index')
            ->with('sukses', 'Rencana anggaran berhasil diperbarui.');
    }

    public function destroy(Anggaran $anggaran)
    {
        $anggaran->delete();

        return redirect()->route(auth()->user()->role . '.anggaran.index')
            ->with('sukses', 'Rencana anggaran berhasil dihapus.');
    }
}