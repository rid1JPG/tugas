<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primary Key (Auto Increment)
            
            // Kode barang harus unik (tidak boleh ada yang sama)
            $table->string('kode_barang')->unique(); 
            
            $table->string('nama_barang');
            
            // Decimal direkomendasikan untuk harga/uang agar presisi
            // 15 digit total, 2 digit di belakang koma
            $table->decimal('harga', 15, 2); 
            
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};