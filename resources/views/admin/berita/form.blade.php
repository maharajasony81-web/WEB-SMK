@extends('layouts.admin')
@section('judul', ($item->exists ? 'Edit ' : 'Tambah ').'Berita')
@section('isi')
<form method="POST" enctype="multipart/form-data" class="card p-4" action="{{ $item->exists ? route('admin.berita.update', $item->id) : route('admin.berita.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <label class="form-label" for="judul">Judul</label><input class="form-control mb-3" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" required>
    <label class="form-label" for="tanggal">Tanggal</label><input class="form-control mb-3" type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $item->tanggal?->format('Y-m-d')) }}" required>
    <label class="form-label" for="isi">Isi berita</label><textarea class="form-control mb-3" rows="8" id="isi" name="isi" required>{{ old('isi', $item->isi) }}</textarea>
    <label class="form-label" for="gambar">Gambar (wajib, maks. 2 MB)</label><input class="form-control mb-3" type="file" id="gambar" name="gambar" accept="image/*" @required(! $item->exists)>
    @if ($item->gambar)<img src="{{ asset($item->gambar) }}" class="mb-3" style="max-width:240px" alt="Gambar saat ini">@endif
    <button class="btn btn-danger">Simpan</button>
</form>
@endsection
