<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Tambahkan ini
use Carbon\Carbon; // Untuk waktu

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan data dummy array
        $data = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Laptop ASUS ROG',
                'harga' => 15000000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Mouse Logitech Wireless',
                'harga' => 150000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Keyboard Mechanical Rexus',
                'harga' => 450000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Monitor Samsung 24 Inch',
                'harga' => 2300000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Printer Epson L3210',
                'harga' => 2100000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        // Insert ke tabel products
        DB::table('products')->insert($data);
    }
}