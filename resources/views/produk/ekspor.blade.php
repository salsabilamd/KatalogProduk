@extends('layouts.app')
@section('judul', 'Ekspor Data')
@section('konten')
<h1 class="h4 mb-3">Ekspor Data Produk</h1>
<div class="alert alert-success">
    File <code>storage/app/.../ekspor/produk.csv</code> berhasil ditulis ({{ count($isi) - 1 }} produk). Isi file yang dibaca kembali:
</div>
<pre class="bg-light border rounded p-3">@foreach ($isi as $baris){{ $baris }}
@endforeach</pre>
@endsection
