<?php
 
namespace App\Console\Commands;
 
use App\Helpers\ProdukHelper;
use Illuminate\Console\Command;
 
/**
 * Perintah konsol: membaca harga dan diskon dari keyboard, lalu menampilkan harga akhir.
 * Author: <nama asesi> | Versi 1.0 | <tanggal>
 */
class HitungDiskon extends Command
{
    protected $signature = 'produk:hitung';
 
    protected $description = 'Menghitung harga akhir produk dari input keyboard';
 
    public function handle(): void
    {
        $harga = (int) $this->ask('Masukkan harga (Rp)');
        $diskon = (int) $this->ask('Masukkan diskon (%)');
 
        if ($harga < 0 || $diskon < 0 || $diskon > 100) {
            $this->error('Harga harus >= 0 dan diskon 0-100.');
 
            return;
        }
 
        $akhir = ProdukHelper::hitungHargaAkhir($harga, $diskon);
        $this->info('Harga akhir: Rp ' . number_format($akhir, 0, ',', '.'));
    }
}
