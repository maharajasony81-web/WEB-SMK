@extends('layouts.admin')
@section('judul', ($item->exists ? 'Edit ' : 'Tambah ').'Album')
@section('isi')
<form method="POST" enctype="multipart/form-data" class="card p-4" action="{{ $item->exists ? route('admin.galeri.update', $item->id) : route('admin.galeri.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <label class="form-label" for="nama_album">Nama album</label><input class="form-control mb-3" id="nama_album" name="nama_album" value="{{ old('nama_album', $item->nama_album) }}" required>
    <label class="form-label" for="tanggal">Tanggal</label><input class="form-control mb-3" type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $item->tanggal?->format('Y-m-d')) }}">
    <label class="form-label" for="deskripsi">Deskripsi</label><textarea class="form-control mb-3" id="deskripsi" name="deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea>
    <label class="form-label" for="foto">Foto (bisa pilih beberapa)</label><input class="form-control mb-3" type="file" id="foto" name="foto[]" accept="image/*" multiple @required(! $item->exists)>
    <button class="btn btn-danger">Simpan</button>
</form>
@if ($item->exists)
    <div class="row g-3 mt-2">
        @foreach ($item->foto as $f)
            <div class="col-md-3">
                <img class="img-fluid rounded mb-1" src="{{ asset($f->file_foto) }}" alt="Foto album">
                <form method="POST" action="{{ route('admin.foto.hapus', $f->id) }}" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </div>
        @endforeach
    </div>
@endif
@endsection
