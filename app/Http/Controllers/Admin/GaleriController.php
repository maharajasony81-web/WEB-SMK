<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\{Berkas, Controller};
use App\Models\{FotoGaleri, Galeri};
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    use Berkas;

    public function index()
    {
        return view('admin.galeri.index', ['daftar' => Galeri::withCount('foto')->latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.galeri.form', ['item' => new Galeri]);
    }

    public function store(Request $request)
    {
        $album = Galeri::create($this->validasi($request, true));
        $this->unggahFoto($request, $album);

        return redirect()->route('admin.galeri.index')->with('pesan', 'Album ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin.galeri.form', ['item' => Galeri::with('foto')->findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $album = Galeri::findOrFail($id);
        $album->update($this->validasi($request, false));
        $this->unggahFoto($request, $album);

        return back()->with('pesan', 'Album diperbarui.');
    }

    public function destroy(int $id)
    {
        $album = Galeri::with('foto')->findOrFail($id);
        $album->foto->each(fn ($f) => $this->hapusBerkas($f->file_foto));
        $album->delete();

        return back()->with('pesan', 'Album dihapus.');
    }

    public function hapusFoto(int $id)
    {
        $foto = FotoGaleri::findOrFail($id);
        $this->hapusBerkas($foto->file_foto);
        $foto->delete();

        return back()->with('pesan', 'Foto dihapus.');
    }

    private function validasi(Request $request, bool $baru): array
    {
        $data = $request->validate([
            'nama_album' => 'required|max:150',
            'deskripsi' => 'nullable',
            'tanggal' => 'nullable|date',
            'foto' => [$baru ? 'required' : 'nullable', 'array'],
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['foto']);

        return $data;
    }

    private function unggahFoto(Request $request, Galeri $album): void
    {
        foreach ($request->file('foto', []) as $file) {
            $album->foto()->create(['file_foto' => $this->simpanBerkas($file, 'galeri')]);
        }
    }
}
