<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produk::create([
            'NamaProduk' => 'Produk A',
            'Harga'      => 10000,
            'Stok'       => 50,
        ]);
    }
}