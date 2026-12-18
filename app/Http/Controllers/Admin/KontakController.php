<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KontakSekolah;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function edit()
    {
        return view('admin.kontak', ['data' => KontakSekolah::firstOrFail()]);
    }

    public function update(Request $request)
    {
        KontakSekolah::firstOrFail()->update($request->validate([
            'alamat' => 'required',
            'telepon' => 'nullable|max:20',
            'email' => 'nullable|email',
            'jam_operasional' => 'nullable|max:100',
            'facebook' => 'nullable|url:http,https',
            'instagram' => 'nullable|url:http,https',
            'youtube' => 'nullable|url:http,https',
        ]));

        return back()->with('pesan', 'Kontak diperbarui.');
    }
}
