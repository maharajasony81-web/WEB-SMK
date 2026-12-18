<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Berita, Galeri, Pengumuman};

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['jumlah' => [
            'Berita' => Berita::count(),
            'Pengumuman' => Pengumuman::count(),
            'Album galeri' => Galeri::count(),
        ]]);
    }
}
