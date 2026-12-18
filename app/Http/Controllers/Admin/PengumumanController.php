<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\{Berkas, Controller};
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengumumanController extends Controller
{
    use Berkas;

    public function index()
    {
        return view('admin.pengumuman.index', ['daftar' => Pengumuman::latest('tanggal')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.pengumuman.form', ['item' => new Pengumuman]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['lampiran'] = $this->simpanBerkas($request->file('lampiran'), 'pengumuman');
        $data['pengguna_id'] = $request->user()->id;
        Pengumuman::create($data);

        return redirect()->route('admin.pengumuman.index')->with('pesan', 'Pengumuman ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin.pengumuman.form', ['item' => Pengumuman::findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $item = Pengumuman::findOrFail($id);
        $data = $this->validasi($request, false);
        if ($request->hasFile('lampiran')) {
            $this->hapusBerkas($item->lampiran);
            $data['lampiran'] = $this->simpanBerkas($request->file('lampiran'), 'pengumuman');
        }
        $item->update($data);

        return redirect()->route('admin.pengumuman.index')->with('pesan', 'Pengumuman diperbarui.');
    }

    public function destroy(int $id)
    {
        $item = Pengumuman::findOrFail($id);
        $this->hapusBerkas($item->lampiran);
        $item->delete();

        return back()->with('pesan', 'Pengumuman dihapus.');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'judul' => 'required|max:200',
            'tanggal' => 'required|date',
            'isi' => 'nullable',
            'lampiran' => [$baru ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
        ]);
    }
}
