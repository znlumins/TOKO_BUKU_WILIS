<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            
            // 1. KITA BIARKAN shop_id ADA DULU (Supaya sejarahnya urut)
            // Nanti kolom ini akan dihapus oleh file migrasi "Change"
            $table->foreignId('shop_id')->nullable()->constrained('shops')->onDelete('cascade');
            
            // 2. INI YANG TADI ERROR (HILANG). KITA KEMBALIKAN.
            $table->string('title');       
            
            $table->string('author');
            $table->text('description');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};