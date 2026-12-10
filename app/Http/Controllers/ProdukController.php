<?php
 
namespace App\Http\Controllers;
 
use App\Helpers\ProdukHelper;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
/**
 * Controller Produk: alur daftar, tambah, dan ekspor produk.
 * Author: <nama asesi> | Versi 1.0 | <tanggal>
 */
class ProdukController extends Controller
{
    /** Daftar kategori yang boleh dipilih. */
    public const KATEGORI = ['Makanan', 'Minuman', 'Kerajinan'];
 
    /**
     * Menampilkan daftar produk terurut dari harga akhir termurah.
     */
    public function index()
    {
        $mulai = microtime(true);
 
        // Ambil hanya kolom yang ditampilkan agar hemat memori (array 2 dimensi)
        $daftar = Produk::select(['id', 'nama', 'kategori', 'harga', 'diskon', 'stok'])
            ->get()
            ->toArray();
 
        $durasi = round((microtime(true) - $mulai) * 1000, 2);   // milidetik
 
        // Perulangan: hitung harga akhir dan label untuk setiap produk
        foreach ($daftar as $i => $item) {
            $daftar[$i]['harga_akhir'] = ProdukHelper::hitungHargaAkhir($item['harga'], $item['diskon']);
            $daftar[$i]['label'] = $item['diskon'] > 0 ? 'Diskon' : '';    // percabangan
        }
 
        $daftar = ProdukHelper::urutkanTermurah($daftar);
        $jumlah = count($daftar);                                           // panjang array
 
        return view('produk.index', compact('daftar', 'jumlah', 'durasi'));
    }
 
    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        return view('produk.create', ['kategori' => self::KATEGORI]);
    }
 
    /**
     * Memvalidasi lalu menyimpan produk baru ke basis data.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|in:' . implode(',', self::KATEGORI),
            'harga' => 'required|integer|min:0',
            'diskon' => 'nullable|integer|between:0,100',
            'stok' => 'required|integer|min:0',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'between' => ':attribute harus di antara :min dan :max.',
            'in' => ':attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
        ]);
 
        $data['diskon'] = $data['diskon'] ?? 0;
        $data['tersedia'] = $data['stok'] > 0;
 
        try {
            Produk::create($data);
            ProdukHelper::catatAktivitas('Tambah produk ' . $data['nama']);
        } catch (\Throwable $e) {
            report($e);   // detail error tersimpan di storage/logs/laravel.log
 
            return back()->withInput()->withErrors(['umum' => 'Data gagal disimpan, coba lagi.']);
        }
 
        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil disimpan.');
    }
 
    /**
     * Menulis seluruh produk ke file CSV, lalu membaca kembali isinya.
     */
    public function ekspor()
    {
        $baris = ['nama,kategori,harga,diskon,stok'];
 
        foreach (Produk::all() as $p) {
            $baris[] = implode(',', [
                ProdukHelper::selCsv($p->nama),
                ProdukHelper::selCsv($p->kategori),
                $p->harga,
                $p->diskon,
                $p->stok,
            ]);
        }
 
        try {
            Storage::put('ekspor/produk.csv', implode(PHP_EOL, $baris));           // tulis file
            ProdukHelper::catatAktivitas('Ekspor ' . (count($baris) - 1) . ' produk');
            $isi = explode(PHP_EOL, Storage::get('ekspor/produk.csv'));             // baca file
        } catch (\Throwable $e) {
            report($e);
 
            return redirect()->route('produk.index')->withErrors(['umum' => 'Ekspor gagal, periksa izin folder storage.']);
        }
 
        return view('produk.ekspor', ['isi' => $isi]);
    }
}
