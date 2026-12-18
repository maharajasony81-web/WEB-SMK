@extends('layouts.guest')
@section('judul', $item->judul)
@section('isi')
<article class="col-lg-8 mx-auto">
    <h1>{{ $item->judul }}</h1>
    <p class="text-secondary">{{ $item->tanggal->format('d-m-Y') }}</p>
    <img class="img-fluid rounded-4 mb-4" src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}">
    <div>{!! nl2br(e($item->isi)) !!}</div>
    <a class="btn btn-merah mt-4" href="{{ route('berita') }}">Kembali</a>
</article>
@endsection
