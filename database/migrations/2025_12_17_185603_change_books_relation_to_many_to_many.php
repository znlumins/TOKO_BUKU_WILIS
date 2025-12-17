<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. BUAT TABEL PIVOT (book_shop)
        // Cek dulu biar gak error kalau tabelnya udah ada
        if (!Schema::hasTable('book_shop')) {
            Schema::create('book_shop', function (Blueprint $table) {
                $table->id();
                $table->foreignId('book_id')->constrained()->onDelete('cascade');
                $table->foreignId('shop_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }

        // 2. HAPUS KOLOM LAMA (shop_id) DARI TABEL BOOKS
        if (Schema::hasColumn('books', 'shop_id')) {
            Schema::table('books', function (Blueprint $table) {
                // Hapus Foreign Key dulu (Pakai array sintaks Laravel biar aman)
                // Note: Nama foreign key biasanya 'nama_tabel_nama_kolom_foreign'
                $table->dropForeign(['shop_id']); 
                
                // Baru hapus kolomnya
                $table->dropColumn('shop_id');
            });
        }
    }

    public function down(): void
    {
        // ROLLBACK: Kembalikan seperti semula
        
        // 1. Hapus tabel pivot
        Schema::dropIfExists('book_shop');

        // 2. Kembalikan kolom shop_id
        if (!Schema::hasColumn('books', 'shop_id')) {
            Schema::table('books', function (Blueprint $table) {
                $table->foreignId('shop_id')->nullable()->constrained('shops')->onDelete('cascade');
            });
        }
    }
};