@extends('layouts.app')
@section('judul', 'Tambah Produk')
@section('konten')
<h1 class="h4 mb-3">Tambah Produk</h1>
 
<form id="form-produk" method="POST" action="{{ route('produk.store') }}" class="col-md-6" novalidate>
    @csrf
    {{-- Urutan pengisian: 1 nama, 2 kategori, 3 harga, 4 diskon, 5 stok --}}
    <div class="mb-3">
        <label for="nama" class="form-label">1. Nama produk *</label>
        <input id="nama" name="nama" class="form-control wajib" value="{{ old('nama') }}" maxlength="100">
        @error('nama') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="kategori" class="form-label">2. Kategori *</label>
        <select id="kategori" name="kategori" class="form-select wajib">
            <option value="">-- pilih --</option>
            @foreach ($kategori as $k)
                <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="harga" class="form-label">3. Harga (Rp) *</label>
        <input id="harga" name="harga" type="number" class="form-control wajib" value="{{ old('harga') }}">
        @error('harga') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="diskon" class="form-label">4. Diskon (%)</label>
        <input id="diskon" name="diskon" type="number" class="form-control" value="{{ old('diskon', 0) }}">
        @error('diskon') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="stok" class="form-label">5. Stok *</label>
        <input id="stok" name="stok" type="number" class="form-control wajib" value="{{ old('stok') }}">
        @error('stok') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <button id="tombol-simpan" type="submit" class="btn btn-primary" disabled>Simpan</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
 
@push('skrip')
<script>
    // Tombol Simpan aktif hanya jika semua isian bertanda .wajib sudah terisi
    const isian = document.querySelectorAll('#form-produk .wajib');
    const tombol = document.getElementById('tombol-simpan');
 
    function periksaIsian() {
        tombol.disabled = [...isian].some(el => el.value.trim() === '');
    }
 
    isian.forEach(el => {
        el.addEventListener('input', periksaIsian);
        el.addEventListener('change', periksaIsian);
    });
    periksaIsian();   // jalankan sekali saat halaman dibuka (misalnya setelah gagal validasi)
</script>
@endpush
