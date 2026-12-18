@extends('layouts.admin')
@section('judul', 'Dashboard')
@section('isi')
<p>Selamat datang, {{ auth()->user()->nama }}.</p>
<div class="row g-3">
    @foreach ($jumlah as $nama => $n)
        <div class="col-md-4"><div class="card p-4"><div>{{ $nama }}</div><div class="display-6 fw-bold">{{ $n }}</div></div></div>
    @endforeach
</div>
@endsection
