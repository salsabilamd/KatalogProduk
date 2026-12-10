@extends('layouts.app')
@section('judul', 'Beranda')
@section('konten')
<div class="p-4 bg-light rounded">
    <h1 class="h3">Katalog Produk UMKM</h1>
    <p class="mb-3">Catat produk, lihat harga setelah diskon, dan ekspor data ke CSV.</p>
    <a href="{{ route('produk.index') }}" class="btn btn-primary">Lihat Daftar Produk</a>
    <a href="{{ route('produk.create') }}" class="btn btn-outline-primary">Tambah Produk</a>
</div>
@endsection
