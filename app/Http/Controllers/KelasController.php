<?php

namespace App\Http\Controllers;

use App\Http\Requests\KelasRequest;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $kelas = Kelas::withCount('siswa')
            ->when($cari, function ($q) use ($cari) {
                $q->where('nama_kelas', 'like', "%{$cari}%")
                  ->orWhere('tingkat', 'like', "%{$cari}%");
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        return view('master.kelas.index', compact('kelas', 'cari'));
    }

    public function create()
    {
        return view('master.kelas.form');
    }

    public function store(KelasRequest $request)
    {
        Kelas::create($request->validated());

        return redirect()->route(auth()->user()->role . '.kelas.index')
            ->with('sukses', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela) // Parameter resource bawaan Laravel untuk 'kelas' adalah $kela
    {
        $kelas = $kela;
        return view('master.kelas.form', compact('kelas'));
    }

    public function update(KelasRequest $request, Kelas $kela)
    {
        $kela->update($request->validated());

        return redirect()->route(auth()->user()->role . '.kelas.index')
            ->with('sukses', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        if ($kela->siswa()->exists()) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih memiliki data siswa.');
        }

        $kela->delete();

        return redirect()->route(auth()->user()->role . '.kelas.index')
            ->with('sukses', 'Data kelas berhasil dihapus.');
    }
}