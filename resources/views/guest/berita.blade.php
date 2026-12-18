@extends('layouts.guest')
@section('judul', 'Berita Sekolah')
@section('isi')
<div class="text-center mb-4"><div class="label">Informasi</div><h1>Berita Sekolah</h1></div>
<form class="mb-4"><input class="form-control rounded-pill px-4" type="search" name="cari" value="{{ $cari }}" placeholder="Cari berita" aria-label="Cari berita"></form>
<div class="row g-4">
    @forelse ($berita as $item)
        <div class="col-md-4">@include('guest.kartu-berita')</div>
    @empty
        <p class="text-center text-secondary">Berita tidak ditemukan.</p>
    @endforelse
</div>
<div class="mt-4">{{ $berita->links() }}</div>
@endsection
