<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama jika ada
        DB::table('pengguna')->truncate();
        
        // Insert data baru
        DB::table('pengguna')->insert([
            [
                'username' => 'admin',
                'password' => md5('admin123'),
                'nama_lengkap' => 'Administrator',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'username' => 'staff',
                'password' => md5('staff123'),
                'nama_lengkap' => 'Staff Gudang',
                'role' => 'staff',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}