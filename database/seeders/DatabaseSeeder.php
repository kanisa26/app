<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'nama_produk' => 'ASUS TUF Gaming A15',
                'harga' => 11199000,
                'stok' => 5,
            ],
            [
                'nama_produk' => 'Lenovo LQQ 15',
                'harga' => 12799000,
                'stok' => 8
            ],
            [
                'nama_produk' => 'hp vICTUS 15',
                'harga' => 12699000,
                'stok' => 6
            ]

        ]);
    }
}
