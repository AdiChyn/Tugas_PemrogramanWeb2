<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        DB::table('supplier')->truncate();

        $supplier = [
            ['nama' => 'PT Sinar Jaya Abadi', 'kontak' => '0812-3456-7890', 'alamat' => 'Jl. Merdeka No. 12, Jakarta Pusat'],
            ['nama' => 'CV Maju Bersama', 'kontak' => '0813-2233-4455', 'alamat' => 'Jl. Ahmad Yani No. 45, Bandung'],
            ['nama' => 'UD Sumber Rejeki', 'kontak' => '0821-5566-7788', 'alamat' => 'Jl. Diponegoro No. 8, Surabaya'],
            ['nama' => 'PT Karya Mandiri', 'kontak' => '0857-1122-3344', 'alamat' => 'Jl. Gajah Mada No. 21, Semarang'],
            ['nama' => 'CV Berkah Sentosa', 'kontak' => '0819-9988-7766', 'alamat' => 'Jl. Sudirman No. 33, Medan'],
            ['nama' => 'PT Cahaya Nusantara', 'kontak' => '0878-4455-6677', 'alamat' => 'Jl. Pahlawan No. 17, Yogyakarta'],
            ['nama' => 'UD Tiga Putra', 'kontak' => '0822-3344-5566', 'alamat' => 'Jl. Pasar Baru No. 5, Malang'],
            ['nama' => 'PT Anugerah Sejahtera', 'kontak' => '0812-7788-9900', 'alamat' => 'Jl. Gatot Subroto No. 90, Denpasar'],
            ['nama' => 'CV Mitra Usaha', 'kontak' => '0853-6677-8899', 'alamat' => 'Jl. Pemuda No. 28, Makassar'],
            ['nama' => 'UD Sinar Harapan', 'kontak' => '0811-2233-4455', 'alamat' => 'Jl. Kartini No. 14, Palembang'],
        ];

        $data = [];

        foreach ($supplier as $item) {
            $data[] = [
                'nama_supplier' => $item['nama'],
                'kontak' => $item['kontak'],
                'alamat' => $item['alamat'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('supplier')->insert($data);
    }
}
