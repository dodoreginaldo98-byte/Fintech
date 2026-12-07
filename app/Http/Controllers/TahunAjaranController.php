<?php

namespace App\Http\Controllers;

use App\Http\Requests\TahunAjaranRequest;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $tahunAjaran = TahunAjaran::when($cari, function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%");
            })
            ->orderByDesc('aktif')
            ->orderByDesc('nama')
            ->paginate(10)
            ->withQueryString();

        return view('master.tahun-ajaran.index', compact('tahunAjaran', 'cari'));
    }

    public function create()
    {
        return view('master.tahun-ajaran.form');
    }

    public function store(TahunAjaranRequest $request)
    {
        $data = $request->validated();
        $data['aktif'] = $request->boolean('aktif');

        DB::transaction(function () use ($data) {
            // Jika tahun ajaran ini diset aktif, nonaktifkan yang lain
            if ($data['aktif']) {
                TahunAjaran::where('aktif', true)->update(['aktif' => false]);
            }
            TahunAjaran::create($data);
        });

        return redirect()->route(auth()->user()->role . '.tahun-ajaran.index')
            ->with('sukses', 'Data tahun ajaran berhasil ditambahkan.');
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('master.tahun-ajaran.form', compact('tahunAjaran'));
    }

    public function update(TahunAjaranRequest $request, TahunAjaran $tahunAjaran)
    {
        $data = $request->validated();
        $data['aktif'] = $request->boolean('aktif');

        DB::transaction(function () use ($data, $tahunAjaran) {
            if ($data['aktif']) {
                TahunAjaran::where('id', '!=', $tahunAjaran->id)
                    ->where('aktif', true)
                    ->update(['aktif' => false]);
            }
            $tahunAjaran->update($data);
        });

        return redirect()->route(auth()->user()->role . '.tahun-ajaran.index')
            ->with('sukses', 'Data tahun ajaran berhasil diperbarui.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->tagihan()->exists() || $tahunAjaran->anggaran()->exists()) {
            return back()->with('error', 'Tahun ajaran tidak dapat dihapus karena sudah memiliki data tagihan atau anggaran.');
        }

        $tahunAjaran->delete();

        return redirect()->route(auth()->user()->role . '.tahun-ajaran.index')
            ->with('sukses', 'Data tahun ajaran berhasil dihapus.');
    }
}