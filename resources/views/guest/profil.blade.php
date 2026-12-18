@extends('layouts.guest')
@section('judul', 'Profil Sekolah')
@section('isi')
<div class="text-center mb-4"><div class="label">Tentang</div><h1>Profil Sekolah</h1></div>
<p class="text-center">NPSN: {{ $profil?->npsn ?? '-' }} | Akreditasi: {{ $profil?->akreditasi ?? '-' }}</p>
@foreach (['sejarah' => 'Sejarah', 'visi' => 'Visi', 'misi' => 'Misi', 'tugas_tanggung_jawab' => 'Tugas dan Tanggung Jawab'] as $kolom => $nama)
    <div class="kartu p-4 mb-3"><h2 class="h4">{{ $nama }}</h2><div>{!! nl2br(e($profil?->$kolom ?? 'Belum diisi.')) !!}</div></div>
@endforeach
@if ($profil?->struktur_organisasi)
    <h2 class="h4 mt-4">Struktur Organisasi</h2>
    <img class="img-fluid rounded-4" src="{{ asset($profil->struktur_organisasi) }}" alt="Struktur organisasi">
@endif
@endsection
