<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\{Berkas, Controller};
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    use Berkas;

    public function index()
    {
        return view('admin.berita.index', ['daftar' => Berita::latest('tanggal')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.berita.form', ['item' => new Berita]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['gambar'] = $this->simpanBerkas($request->file('gambar'), 'berita');
        $data['pengguna_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['judul']).'-'.Str::lower(Str::random(6));
        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('pesan', 'Berita ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin.berita.form', ['item' => Berita::findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $item = Berita::findOrFail($id);
        $data = $this->validasi($request, false);
        if ($request->hasFile('gambar')) {
            $this->hapusBerkas($item->gambar);
            $data['gambar'] = $this->simpanBerkas($request->file('gambar'), 'berita');
        }
        $item->update($data);

        return redirect()->route('admin.berita.index')->with('pesan', 'Berita diperbarui.');
    }

    public function destroy(int $id)
    {
        $item = Berita::findOrFail($id);
        $this->hapusBerkas($item->gambar);
        $item->delete();

        return back()->with('pesan', 'Berita dihapus.');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'judul' => 'required|max:200',
            'tanggal' => 'required|date',
            'isi' => 'required',
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
