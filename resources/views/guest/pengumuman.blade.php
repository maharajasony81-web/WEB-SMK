@extends('layouts.guest')
@section('judul', 'Pengumuman')
@section('isi')
<div class="text-center mb-4"><div class="label">Informasi</div><h1>Pengumuman</h1></div>
@forelse ($pengumuman as $p)
    <div class="kartu p-4 mb-3 d-flex flex-wrap flex-row justify-content-between align-items-center gap-3">
        <div><h2 class="h5">{{ $p->judul }}</h2><small class="text-secondary">{{ $p->tanggal->format('d-m-Y') }}</small><div>{!! nl2br(e($p->isi)) !!}</div></div>
        <a class="btn btn-merah" href="{{ asset($p->lampiran) }}" download>Unduh file</a>
    </div>
@empty
    <p class="text-center text-secondary">Belum ada pengumuman.</p>
@endforelse
{{ $pengumuman->links() }}
@endsection
