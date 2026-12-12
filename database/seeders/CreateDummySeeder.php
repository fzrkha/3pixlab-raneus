<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'username' => 'superadmin',
                'profile' => 'default.png',
                'nama' => 'Super Admin',
                'password' => Hash::make('ada12345'),
                'email' => 'superadmin@gmail.com',
                'no_telp' => '081234567890',
                'alamat' => 'Jakarta',
                'level' => 'superadmin',
            ],
            [
                'username' => 'admin',
                'profile' => 'default.png',
                'nama' => 'Admin',
                'password' => Hash::make('ada12345'),
                'email' => 'admin@gmail.com',
                'no_telp' => '081234567891',
                'alamat' => 'Jakarta',
                'level' => 'admin',
            ],
        ];

        foreach ($data as $pengguna) {
            DB::table('pengguna')->insert($pengguna);
        }
    }
}
