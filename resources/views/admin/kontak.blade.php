@extends('layouts.admin')
@section('judul', 'Kelola Kontak')
@section('isi')
<form method="POST" class="card p-4">
    @csrf @method('PUT')
    @foreach (['alamat' => 'Alamat', 'telepon' => 'Telepon / WhatsApp', 'email' => 'Email', 'jam_operasional' => 'Jam operasional', 'facebook' => 'Link Facebook', 'instagram' => 'Link Instagram', 'youtube' => 'Link YouTube'] as $k => $l)
        <label class="form-label" for="{{ $k }}">{{ $l }}</label><input class="form-control mb-3" id="{{ $k }}" name="{{ $k }}" value="{{ old($k, $data->$k) }}">
    @endforeach
    <button class="btn btn-danger">Simpan</button>
</form>
@endsection
