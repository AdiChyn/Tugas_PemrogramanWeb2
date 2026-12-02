<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run()
    {
        DB::table('barang')->truncate();

        $produk = [
            ['nama' => 'Televisi LED 32 Inci', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Kulkas Dua Pintu', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Mesin Cuci Otomatis', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Kipas Angin Berdiri', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Setrika Listrik', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Rice Cooker', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Blender Kaca', 'kategori' => 'Elektronik', 'satuan' => 'unit'],
            ['nama' => 'Lampu LED 12 Watt', 'kategori' => 'Elektronik', 'satuan' => 'pcs'],
            ['nama' => 'Kabel Listrik 2x1.5 mm', 'kategori' => 'Elektronik', 'satuan' => 'meter'],
            ['nama' => 'Saklar Lampu Ganda', 'kategori' => 'Elektronik', 'satuan' => 'pcs'],

            ['nama' => 'Kemeja Batik Pria', 'kategori' => 'Pakaian', 'satuan' => 'pcs'],
            ['nama' => 'Kaos Polos Katun', 'kategori' => 'Pakaian', 'satuan' => 'pcs'],
            ['nama' => 'Celana Jeans Panjang', 'kategori' => 'Pakaian', 'satuan' => 'pcs'],
            ['nama' => 'Jaket Hoodie', 'kategori' => 'Pakaian', 'satuan' => 'pcs'],
            ['nama' => 'Daster Batik Wanita', 'kategori' => 'Pakaian', 'satuan' => 'pcs'],
            ['nama' => 'Sandal Jepit', 'kategori' => 'Pakaian', 'satuan' => 'pasang'],
            ['nama' => 'Kaos Kaki Sekolah', 'kategori' => 'Pakaian', 'satuan' => 'pasang'],

            ['nama' => 'Beras Premium 5 Kg', 'kategori' => 'Makanan', 'satuan' => 'karung'],
            ['nama' => 'Minyak Goreng 2 Liter', 'kategori' => 'Makanan', 'satuan' => 'botol'],
            ['nama' => 'Gula Pasir 1 Kg', 'kategori' => 'Makanan', 'satuan' => 'kg'],
            ['nama' => 'Telur Ayam 1 Kg', 'kategori' => 'Makanan', 'satuan' => 'kg'],
            ['nama' => 'Mie Instan Goreng', 'kategori' => 'Makanan', 'satuan' => 'dus'],
            ['nama' => 'Tepung Terigu 1 Kg', 'kategori' => 'Makanan', 'satuan' => 'kg'],
            ['nama' => 'Biskuit Kelapa', 'kategori' => 'Makanan', 'satuan' => 'kaleng'],
            ['nama' => 'Kopi Bubuk Sachet', 'kategori' => 'Minuman', 'satuan' => 'box'],
            ['nama' => 'Teh Celup Kotak', 'kategori' => 'Minuman', 'satuan' => 'box'],
            ['nama' => 'Air Mineral 600 ml', 'kategori' => 'Minuman', 'satuan' => 'dus'],
            ['nama' => 'Susu UHT 1 Liter', 'kategori' => 'Minuman', 'satuan' => 'kotak'],
            ['nama' => 'Sirup Markisa', 'kategori' => 'Minuman', 'satuan' => 'botol'],

            ['nama' => 'Buku Tulis 38 Lembar', 'kategori' => 'Alat Tulis', 'satuan' => 'lusin'],
            ['nama' => 'Pulpen Hitam', 'kategori' => 'Alat Tulis', 'satuan' => 'box'],
            ['nama' => 'Pensil 2B', 'kategori' => 'Alat Tulis', 'satuan' => 'lusin'],
            ['nama' => 'Penghapus Karet', 'kategori' => 'Alat Tulis', 'satuan' => 'pcs'],
            ['nama' => 'Spidol Whiteboard', 'kategori' => 'Alat Tulis', 'satuan' => 'pcs'],
            ['nama' => 'Map Plastik F4', 'kategori' => 'Alat Tulis', 'satuan' => 'pcs'],

            ['nama' => 'Sabun Mandi Batang', 'kategori' => 'Kebersihan', 'satuan' => 'pcs'],
            ['nama' => 'Sampo Sachet', 'kategori' => 'Kebersihan', 'satuan' => 'box'],
            ['nama' => 'Pasta Gigi 190 gram', 'kategori' => 'Kebersihan', 'satuan' => 'pcs'],
            ['nama' => 'Detergen Bubuk 1 Kg', 'kategori' => 'Kebersihan', 'satuan' => 'kg'],
            ['nama' => 'Pembersih Lantai 1 Liter', 'kategori' => 'Kebersihan', 'satuan' => 'botol'],
        ];

        $data = [];

        foreach ($produk as $i => $item) {
            $hargaBeli = fake()->numberBetween(5000, 500000);

            $data[] = [
                'kode_barang' => 'BRG-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nama_barang' => $item['nama'],
                'kategori' => $item['kategori'],
                'stok' => fake()->numberBetween(0, 200),
                'harga_beli' => $hargaBeli,
                'harga_jual' => (int) round($hargaBeli * 1.2),
                'satuan' => $item['satuan'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('barang')->insert($data);
    }
}
