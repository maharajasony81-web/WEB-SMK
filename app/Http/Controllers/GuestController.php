<?php

namespace App\Http\Controllers;

use App\Models\{Berita, Galeri, Pengumuman, ProfilSekolah};
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function beranda()
    {
        return view('guest.beranda', [
            'profil' => ProfilSekolah::first(),
            'berita' => Berita::latest('tanggal')->take(3)->get(),
            'pengumuman' => Pengumuman::latest('tanggal')->take(3)->get(),
            'album' => Galeri::with('foto')->latest('id')->take(4)->get(),
        ]);
    }

    public function profil()
    {
        return view('guest.profil', ['profil' => ProfilSekolah::first()]);
    }

    public function berita(Request $request)
    {
        $cari = $request->string('cari')->toString();
        $berita = Berita::when($cari, fn ($q) => $q->where('judul', 'like', "%$cari%"))
            ->latest('tanggal')->paginate(9)->withQueryString();

        return view('guest.berita', compact('berita', 'cari'));
    }

    public function beritaDetail(string $slug)
    {
        return view('guest.berita-detail', ['item' => Berita::where('slug', $slug)->firstOrFail()]);
    }

    public function pengumuman()
    {
        return view('guest.pengumuman', ['pengumuman' => Pengumuman::latest('tanggal')->paginate(10)]);
    }

    public function galeri()
    {
        return view('guest.galeri', ['album' => Galeri::with('foto')->latest('id')->get()]);
    }

    public function kontak()
    {
        return view('guest.kontak');
    }
}
