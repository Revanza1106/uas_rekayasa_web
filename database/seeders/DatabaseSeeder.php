<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
            ]
        );

        $produks = [
            ['nama_produk' => 'Kopi Arabica 250g', 'kategori' => 'Minuman', 'harga' => 55000, 'stok' => 24],
            ['nama_produk' => 'Teh Hijau Premium', 'kategori' => 'Minuman', 'harga' => 38000, 'stok' => 40],
            ['nama_produk' => 'Roti Gandum', 'kategori' => 'Makanan', 'harga' => 25000, 'stok' => 15],
            ['nama_produk' => 'Granola Coklat', 'kategori' => 'Makanan', 'harga' => 62000, 'stok' => 18],
            ['nama_produk' => 'Tumbler Stainless 500ml', 'kategori' => 'Perlengkapan', 'harga' => 89000, 'stok' => 12],
            ['nama_produk' => 'Totebag Kanvas', 'kategori' => 'Aksesoris', 'harga' => 45000, 'stok' => 30],
        ];

        foreach ($produks as $produk) {
            Produk::updateOrCreate(['nama_produk' => $produk['nama_produk']], $produk);
        }
    }
}
