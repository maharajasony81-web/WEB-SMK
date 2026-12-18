@extends('layouts.guest')
@section('judul', 'Kegiatan Sekolah')
@section('isi')
<div class="text-center mb-4"><div class="label">Galeri</div><h1>Kegiatan Sekolah</h1></div>
@forelse ($album as $a)
    <h2 class="h4 mt-4">{{ $a->nama_album }}</h2><p class="text-secondary">{{ $a->deskripsi }}</p>
    <div class="row g-3">
        @foreach ($a->foto as $f)
            <div class="col-6 col-md-4"><img class="foto" src="{{ asset($f->file_foto) }}" alt="{{ $a->nama_album }}"></div>
        @endforeach
    </div>
@empty
    <p class="text-center text-secondary">Belum ada album.</p>
@endforelse
@endsection
