<?php
 
namespace App\Helpers;
 
use Illuminate\Support\Facades\Storage;
 
/**
 * Kumpulan fungsi dan prosedur bantu untuk data produk.
 * Author: <nama asesi> | Versi 1.0 | <tanggal>
 */
class ProdukHelper
{
    /**
     * Fungsi: menghitung harga akhir setelah diskon.
     * Initial state : harga (Rupiah) dan diskon (0-100 persen).
     * Final state   : harga akhir dalam Rupiah, dibulatkan.
     */
    public static function hitungHargaAkhir(int $harga, int $diskon): int
    {
        if ($diskon <= 0) {
            return $harga;                  // tanpa diskon, harga tetap
        }
 
        if ($diskon >= 100) {
            return 0;                       // diskon penuh
        }
 
        return (int) round($harga - ($harga * $diskon / 100));
    }
 
    /**
     * Fungsi: mengurutkan array produk dari harga akhir termurah.
     * Initial state : array 2 dimensi [indeks produk][nama kolom].
     * Final state   : array yang sama, terurut naik berdasarkan harga_akhir.
     */
    public static function urutkanTermurah(array $produk): array
    {
        usort($produk, fn ($a, $b) => $a['harga_akhir'] <=> $b['harga_akhir']);
 
        return $produk;
    }
 
    /**
     * Fungsi: mengubah satu nilai menjadi sel CSV yang aman.
     * Initial state : nilai teks/angka.
     * Final state   : teks diapit tanda kutip; kutip di dalamnya digandakan.
     */
    public static function selCsv(string|int $nilai): string
    {
        return '"' . str_replace('"', '""', (string) $nilai) . '"';
    }
 
    /**
     * Prosedur: menambahkan satu baris catatan aktivitas ke file log.
     * Initial state : pesan aktivitas.
     * Final state   : pesan tersimpan di aktivitas.log pada disk local (tanpa nilai balik).
     */
    public static function catatAktivitas(string $pesan): void
    {
        Storage::append('aktivitas.log', now()->format('Y-m-d H:i:s') . ' - ' . $pesan);
    }
}
