<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengaturanSekolahRequest;
use App\Models\PengaturanSekolah;
use Illuminate\Support\Facades\Storage;

class PengaturanSekolahController extends Controller
{
    public function edit()
    {
        $sekolah = PengaturanSekolah::firstOrCreate([], [
            'nama_sekolah'   => 'SMP IT SPPedia Nusantara',
            'alamat'         => 'Jl. Pendidikan Raya No. 10, Baringin, Sumatera Barat',
            'telepon'        => '(0752) 555-0199',
            'email'          => 'admin@sppedia.test',
            'kepala_sekolah' => 'Drs. H. Ahmad Fauzi, M.Pd.',
        ]);

        return view('pengaturan.sekolah', compact('sekolah'));
    }

    public function update(PengaturanSekolahRequest $request)
    {
        $sekolah = PengaturanSekolah::firstOrFail();
        $data    = $request->validated();

        if ($request->hasFile('logo')) {
            if ($sekolah->logo) {
                Storage::disk('public')->delete($sekolah->logo);
            }
            $data['logo'] = $request->file('logo')->store('sekolah', 'public');
        }

        $sekolah->update($data);

        return back()->with('sukses', 'Profil & pengaturan sekolah berhasil disimpan.');
    }
}