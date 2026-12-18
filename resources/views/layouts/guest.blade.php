<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') - SMK Negeri 1 Lumbanjulu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--merah:#d51f29}
        body{font-family:Poppins,sans-serif;color:#111}
        h1,h2,h3{font-weight:800}
        .navbar{background:#f8f8f8;box-shadow:0 2px 10px rgba(0,0,0,.07)}
        .btn-merah{background:var(--merah);color:#fff;border-radius:40px;padding:.6rem 1.8rem}
        .btn-merah:hover{background:#a9151e;color:#fff;transform:translateY(-2px)}
        .label{color:var(--merah);font-size:1.4rem;font-weight:500}
        .kartu{background:#f8f8f8;border:0;border-radius:24px;transition:.25s}
        .kartu:hover{transform:translateY(-4px);box-shadow:0 10px 22px rgba(0,0,0,.12)}
        .foto{height:200px;object-fit:cover;border-radius:16px;width:100%}
        a{color:var(--merah)}
        @keyframes naik{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
        main{animation:naik .7s ease both}
        @media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">SMK Negeri 1 Lumbanjulu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                @foreach (['beranda' => 'Beranda', 'profil' => 'Profil', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'galeri' => 'Galeri', 'kontak' => 'Kontak'] as $rute => $nama)
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs($rute.'*')) fw-bold @endif" href="{{ route($rute) }}">{{ $nama }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
<main class="container py-5">@yield('isi')</main>
@php($k = \App\Models\KontakSekolah::first())
<footer class="bg-dark text-white py-5">
    <div class="container row mx-auto g-4">
        <div class="col-md-5"><h5>SMK Negeri 1 Lumbanjulu</h5><p>{{ $k?->alamat }}</p></div>
        <div class="col-md-4"><h5>Kontak</h5><p>{{ $k?->telepon }}<br>{{ $k?->email }}<br>{{ $k?->jam_operasional }}</p></div>
        <div class="col-md-3"><h5>Media Sosial</h5>
            @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $kolom => $nama)
                @if ($k?->$kolom)<a class="d-block text-white" href="{{ $k->$kolom }}">{{ $nama }}</a>@endif
            @endforeach
        </div>
        <div class="col-12 small border-top pt-3">&copy; {{ date('Y') }} SMK Negeri 1 Lumbanjulu - Kelompok 4</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
