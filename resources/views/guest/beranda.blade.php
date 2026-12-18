@extends('layouts.guest')
@section('isi')
<section class="row align-items-center g-5 mb-5">
    <div class="col-lg-7">
        <div class="label">Selamat Datang</div>
        <h1 class="display-4">SMK Negeri 1 Lumbanjulu</h1>
        <p class="text-secondary">Sekolah kejuruan yang menumbuhkan keterampilan, karakter, dan keberanian untuk berkarya.</p>
        <a class="btn btn-merah" href="{{ route('profil') }}">Profil Sekolah</a>
    </div>
    <div class="col-lg-5 text-center">
        @if ($profil?->logo)<img src="{{ asset($profil->logo) }}" class="img-fluid" alt="Logo sekolah">@endif
    </div>
</section>

<section class="row align-items-center g-5 mb-5">
    @if ($profil?->foto_kepala_sekolah)
        <div class="col-md-4"><img src="{{ asset($profil->foto_kepala_sekolah) }}" class="img-fluid rounded-4" alt="Kepala sekolah"></div>
    @endif
    <div class="col-md-8">
        <div class="label">Sambutan</div><h2>Kepala Sekolah</h2>
        <p>{!! nl2br(e($profil?->sambutan ?? 'Sambutan belum diisi.')) !!}</p>
        <strong>{{ $profil?->nama_kepala_sekolah }}</strong>
    </div>
</section>

<h2 class="mb-4">Berita Terbaru</h2>
<div class="row g-4 mb-5">
    @forelse ($berita as $item)
        <div class="col-md-4">@include('guest.kartu-berita')</div>
    @empty
        <p class="text-secondary">Belum ada berita.</p>
    @endforelse
</div>

<h2 class="mb-4">Pengumuman Terbaru</h2>
<div class="mb-5">
    @forelse ($pengumuman as $p)
        <div class="kartu p-3 px-4 mb-2 d-flex flex-wrap justify-content-between gap-2"><strong>{{ $p->judul }}</strong><a href="{{ asset($p->lampiran) }}" download>Unduh file</a></div>
    @empty
        <p class="text-secondary">Belum ada pengumuman.</p>
    @endforelse
</div>

<h2 class="mb-4">Galeri Kegiatan</h2>
<div class="row g-3">
    @foreach ($album as $a)
        @if ($a->foto->first())
            <div class="col-6 col-md-3"><a href="{{ route('galeri') }}"><img class="foto" src="{{ asset($a->foto->first()->file_foto) }}" alt="{{ $a->nama_album }}"></a></div>
        @endif
    @endforeach
</div>
@endsection
