<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<form method="POST" action="{{ route('login') }}" class="card shadow-sm p-4 mx-auto w-100" style="max-width:400px">
    @csrf
    <h1 class="h3 mb-3">Login Admin</h1>
    @error('email')<div class="alert alert-danger">{{ $message }}</div>@enderror
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    <label class="form-label" for="password">Kata sandi</label>
    <input class="form-control mb-4" id="password" type="password" name="password" required>
    <button class="btn btn-danger">Masuk</button>
    <a class="text-center mt-3" href="{{ route('beranda') }}">Kembali ke beranda</a>
</form>
</body>
</html>
