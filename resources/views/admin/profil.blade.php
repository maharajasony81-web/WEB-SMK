@extends('layouts.admin')
@section('judul', 'Kelola Profil')
@section('isi')
<form method="POST" enctype="multipart/form-data" class="card p-4">
    @csrf @method('PUT')
    @foreach (['nama_sekolah' => 'Nama sekolah', 'npsn' => 'NPSN', 'akreditasi' => 'Akreditasi', 'nama_kepala_sekolah' => 'Nama kepala sekolah'] as $k => $l)
        <label class="form-label" for="{{ $k }}">{{ $l }}</label><input class="form-control mb-3" id="{{ $k }}" name="{{ $k }}" value="{{ old($k, $profil->$k) }}">
    @endforeach
    @foreach (['sambutan' => 'Sambutan kepala sekolah', 'sejarah' => 'Sejarah', 'visi' => 'Visi', 'misi' => 'Misi', 'tugas_tanggung_jawab' => 'Tugas dan tanggung jawab'] as $k => $l)
        <label class="form-label" for="{{ $k }}">{{ $l }}</label><textarea class="form-control mb-3" rows="4" id="{{ $k }}" name="{{ $k }}">{{ old($k, $profil->$k) }}</textarea>
    @endforeach
    @foreach (['logo' => 'Logo', 'foto_kepala_sekolah' => 'Foto kepala sekolah', 'struktur_organisasi' => 'Gambar struktur organisasi'] as $k => $l)
        <label class="form-label" for="{{ $k }}">{{ $l }}</label><input class="form-control mb-1" type="file" id="{{ $k }}" name="{{ $k }}" accept="image/*">
        <div class="mb-3">@if ($profil->$k)<img src="{{ asset($profil->$k) }}" height="80" alt="{{ $l }}">@endif</div>
    @endforeach
    <button class="btn btn-danger">Simpan</button>
</form>
@endsection
