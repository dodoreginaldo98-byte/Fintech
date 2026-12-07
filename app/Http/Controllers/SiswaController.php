<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $cari    = $request->query('cari');
        $kelasId = $request->query('kelas_id');

        // Eager loading relasi kelas dan orangTua untuk menghindari N+1 query
        $siswa = Siswa::with(['kelas', 'orangTua'])
            ->when($cari, function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nis', 'like', "%{$cari}%")
                        ->orWhere('nama', 'like', "%{$cari}%");
                });
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('master.siswa.index', compact('siswa', 'daftarKelas', 'cari', 'kelasId'));
    }

    public function create()
    {
        $daftarKelas    = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $daftarOrangTua = User::where('role', 'orangtua')->where('aktif', true)->orderBy('name')->get();

        return view('master.siswa.form', compact('daftarKelas', 'daftarOrangTua'));
    }

    public function store(SiswaRequest $request)
    {
        Siswa::create($request->validated());

        return redirect()->route(auth()->user()->role . '.siswa.index')
            ->with('sukses', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $daftarKelas    = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $daftarOrangTua = User::where('role', 'orangtua')->where('aktif', true)->orderBy('name')->get();

        return view('master.siswa.form', compact('siswa', 'daftarKelas', 'daftarOrangTua'));
    }

    public function update(SiswaRequest $request, Siswa $siswa)
    {
        $siswa->update($request->validated());

        return redirect()->route(auth()->user()->role . '.siswa.index')
            ->with('sukses', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route(auth()->user()->role . '.siswa.index')
            ->with('sukses', 'Data siswa berhasil dihapus.');
    }
}