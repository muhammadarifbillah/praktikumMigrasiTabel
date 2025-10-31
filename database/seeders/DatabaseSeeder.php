<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Pelanggan::create([
            'nama' => 'Arif Billah',
            'alamat' => 'Bandung',
            'email' => 'arif@gmail.com',
            'no_telepon' => '08123456789'
        ]);

        \App\Models\Produk::create([
            'nama' => 'Laptop ASUS',
            'harga' => 9500000,
            'stok' => 10,
            'deskripsi' => 'Laptop performa tinggi untuk kerja dan belajar'
        ]);
    }

}
