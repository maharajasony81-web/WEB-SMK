@extends('layouts.admin')
@section('judul', ($item->exists ? 'Edit ' : 'Tambah ').'Pengumuman')
@section('isi')
<form method="POST" enctype="multipart/form-data" class="card p-4" action="{{ $item->exists ? route('admin.pengumuman.update', $item->id) : route('admin.pengumuman.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <label class="form-label" for="judul">Judul</label><input class="form-control mb-3" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" required>
    <label class="form-label" for="tanggal">Tanggal</label><input class="form-control mb-3" type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $item->tanggal?->format('Y-m-d')) }}" required>
    <label class="form-label" for="isi">Keterangan</label><textarea class="form-control mb-3" rows="5" id="isi" name="isi">{{ old('isi', $item->isi) }}</textarea>
    <label class="form-label" for="lampiran">File (wajib: PDF, Word, atau Excel, maks. 5 MB)</label><input class="form-control mb-3" type="file" id="lampiran" name="lampiran" accept=".pdf,.doc,.docx,.xls,.xlsx" @required(! $item->exists)>
    @if ($item->lampiran)<a class="mb-3" href="{{ asset($item->lampiran) }}">Lihat file saat ini</a>@endif
    <button class="btn btn-danger">Simpan</button>
</form>
@endsection
