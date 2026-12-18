@extends('layouts.guest')
@section('judul', 'Hubungi Kami')
@section('isi')
<div class="text-center mb-4"><div class="label">Kontak</div><h1>Hubungi Kami</h1></div>
@php($k = \App\Models\KontakSekolah::first())
<div class="col-lg-7 mx-auto">
    @foreach (['alamat' => 'Alamat', 'telepon' => 'WhatsApp / Telepon', 'email' => 'Email', 'jam_operasional' => 'Jam Operasional'] as $kolom => $nama)
        <div class="kartu p-3 px-4 mb-3"><strong>{{ $nama }}</strong><div>{{ $k?->$kolom ?? '-' }}</div></div>
    @endforeach
</div>
@endsection
