# Katalog Produk UMKM
 
Aplikasi web pencatatan produk dan harga setelah diskon, dibangun dengan Laravel.
 
## Cara menjalankan
1. composer install
2. cp .env.example .env   (Windows: copy .env.example .env)
3. php artisan key:generate
4. php artisan migrate
5. php artisan serve  -> buka http://127.0.0.1:8000
 
Perintah konsol: php artisan produk:hitung
 
## Struktur folder
- app/Models/Produk.php                      : model tabel produks
- app/Http/Controllers/ProdukController.php  : alur daftar, tambah, ekspor
- app/Helpers/ProdukHelper.php               : fungsi harga, pengurutan, CSV, log
- app/Console/Commands/HitungDiskon.php      : perintah produk:hitung
- database/migrations/                       : struktur tabel
- resources/views/layouts/app.blade.php      : layout dan menu
- resources/views/produk/                    : halaman daftar, tambah, ekspor
- routes/web.php                             : daftar route
- storage/app/.../ekspor/produk.csv          : hasil ekspor
- storage/app/.../aktivitas.log              : catatan aktivitas
 
## Library
- Laravel (lisensi MIT)
- Bootstrap 5 via CDN jsDelivr (lisensi MIT)
 
Pembuat: <nama asesi> | Versi 1.0 | <tanggal>
