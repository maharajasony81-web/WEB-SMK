<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\{Berkas, Controller};
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    use Berkas;

    public function edit()
    {
        return view('admin.profil', ['profil' => ProfilSekolah::firstOrFail()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_sekolah' => 'required|max:150',
            'npsn' => 'nullable|max:20',
            'akreditasi' => 'nullable|max:10',
            'sejarah' => 'nullable',
            'visi' => 'nullable',
            'misi' => 'nullable',
            'nama_kepala_sekolah' => 'nullable|max:100',
            'sambutan' => 'nullable',
            'tugas_tanggung_jawab' => 'nullable',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_kepala_sekolah' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'struktur_organisasi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $profil = ProfilSekolah::firstOrFail();

        foreach (['logo', 'foto_kepala_sekolah', 'struktur_organisasi'] as $kolom) {
            if ($request->hasFile($kolom)) {
                $this->hapusBerkas($profil->$kolom);
                $data[$kolom] = $this->simpanBerkas($request->file($kolom), 'profil');
            }
        }
        $profil->update($data);

        return back()->with('pesan', 'Profil diperbarui.');
    }
}
