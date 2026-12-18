<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Panel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid"><div class="row min-vh-100">
    <nav class="col-md-3 col-lg-2 bg-dark p-3">
        <div class="text-white fw-bold fs-5 mb-3">Panel Admin</div>
        <ul class="nav nav-pills flex-column">
            @foreach (['admin.dashboard' => 'Dashboard', 'admin.profil' => 'Profil', 'admin.berita.index' => 'Berita', 'admin.pengumuman.index' => 'Pengumuman', 'admin.galeri.index' => 'Galeri', 'admin.kontak' => 'Kontak'] as $rute => $nama)
                <li class="nav-item"><a class="nav-link text-white @if(request()->routeIs(str_replace('.index', '', $rute).'*')) active bg-danger @endif" href="{{ route($rute) }}">{{ $nama }}</a></li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf<button class="btn btn-outline-light w-100">Logout</button></form>
    </nav>
    <main class="col-md-9 col-lg-10 p-4">
        <h1 class="h3 mb-4">@yield('judul')</h1>
        @if (session('pesan'))<div class="alert alert-success">{{ session('pesan') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        @yield('isi')
    </main>
</div></div>
</body>
</html>
