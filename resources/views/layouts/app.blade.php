<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">Katalog Produk</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('beranda') }}">Beranda</a>
            <a class="nav-link" href="{{ route('produk.index') }}">Daftar Produk</a>
            <a class="nav-link" href="{{ route('produk.create') }}">Tambah Produk</a>
            <a class="nav-link" href="{{ route('produk.ekspor') }}">Ekspor Data</a>
        </div>
    </div>
</nav>
<main class="container">
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @error('umum')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
    @yield('konten')
</main>
@stack('skrip')
</body>
</html>
