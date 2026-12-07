<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisBiayaRequest;
use App\Models\JenisBiaya;
use Illuminate\Http\Request;

class JenisBiayaController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $jenisBiaya = JenisBiaya::when($cari, function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('tipe', 'like', "%{$cari}%");
            })
            ->orderByDesc('aktif')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('master.jenis-biaya.index', compact('jenisBiaya', 'cari'));
    }

    public function create()
    {
        return view('master.jenis-biaya.form');
    }

    public function store(JenisBiayaRequest $request)
    {
        $data = $request->validated();
        $data['aktif'] = $request->boolean('aktif');

        JenisBiaya::create($data);

        return redirect()->route(auth()->user()->role . '.jenis-biaya.index')
            ->with('sukses', 'Jenis biaya berhasil ditambahkan.');
    }

    public function edit(JenisBiaya $jenisBiaya)
    {
        return view('master.jenis-biaya.form', compact('jenisBiaya'));
    }

    public function update(JenisBiayaRequest $request, JenisBiaya $jenisBiaya)
    {
        $data = $request->validated();
        $data['aktif'] = $request->boolean('aktif');

        $jenisBiaya->update($data);

        return redirect()->route(auth()->user()->role . '.jenis-biaya.index')
            ->with('sukses', 'Jenis biaya berhasil diperbarui.');
    }

    public function destroy(JenisBiaya $jenisBiaya)
    {
        if ($jenisBiaya->tagihan()->exists()) {
            return back()->with('error', 'Jenis biaya tidak dapat dihapus karena sudah digunakan pada tagihan.');
        }

        $jenisBiaya->delete();

        return redirect()->route(auth()->user()->role . '.jenis-biaya.index')
            ->with('sukses', 'Jenis biaya berhasil dihapus.');
    }
}