@extends('layouts.app')
@section('judul', 'Daftar Produk')
@section('konten')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Daftar Produk ({{ $jumlah }})</h1>
    <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
</div>
 
@if ($jumlah === 0)
    <div class="alert alert-info">Belum ada produk. Silakan tambah produk terlebih dahulu.</div>
@else
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary">
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th class="text-end">Harga (Rp)</th>
                <th class="text-end">Diskon (%)</th>
                <th class="text-end">Harga Akhir (Rp)</th>
                <th class="text-end">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $item['nama'] }}
                        @if ($item['label'])
                            <span class="badge bg-danger">{{ $item['label'] }}</span>
                        @endif
                    </td>
                    <td>{{ $item['kategori'] }}</td>
                    <td class="text-end">{{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="text-end">{{ $item['diskon'] }}</td>
                    <td class="text-end fw-bold">{{ number_format($item['harga_akhir'], 0, ',', '.') }}</td>
                    <td class="text-end">{{ $item['stok'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
 
<p class="text-muted small">Waktu query: {{ $durasi }} ms</p>
@endsection
