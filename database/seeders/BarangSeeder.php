<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::firstOrCreate(
            ['nama_barang' => 'Laptop Asus'],
            [
                'kategori_barang' => 'Laptop',
                'stok' => 10,
                'kondisi_barang' => 'Baik',
            ]
        );

        Barang::firstOrCreate(
            ['nama_barang' => 'Mouse Logtech'],
            [
                'kategori_barang' => 'Aksesoris',
                'stok' => 15,
                'kondisi_barang' => 'Baik',
            ]
        );

        Barang::firstOrCreate(
            ['nama_barang' => 'Keyboard Mechanical'],
            [
                'kategori_barang' => 'Aksesoris',
                'stok' => 8,
                'kondisi_barang' => 'Baik',
            ]
        );
    }
}
