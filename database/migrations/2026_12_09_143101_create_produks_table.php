<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel produks. 
     */
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);                        // teks pendek
            $table->string('kategori', 50);                     // teks pendek
            $table->unsignedInteger('harga');                   // Rupiah, tanpa desimal
            $table->unsignedTinyInteger('diskon')->default(0);  // 0-100 persen
            $table->unsignedInteger('stok')->default(0);        // bilangan bulat >=0
            $table->boolean('tersedia')->default(true);         // ya/tidak
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel produks.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
