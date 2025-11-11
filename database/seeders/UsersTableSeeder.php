<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Manajer
        DB::table('users')->insert([
            'name' => 'Bapak',
            'username' => 'manajer',
            'password' => Hash::make('12345'),
            'role' => 'manajer',
        ]);

        // Penjualan
        DB::table('users')->insert([
            'name' => 'Vira',
            'username' => 'divpenjualan',
            'password' => Hash::make('12345'),
            'role' => 'penjualan',
        ]);

        // Pembelian
        DB::table('users')->insert([
            'name' => 'Okky',
            'username' => 'divpembelian',
            'password' => Hash::make('12345'),
            'role' => 'pembelian',
        ]);

        // Admin
        DB::table('users')->insert([
            'name' => 'Maol',
            'username' => 'admin',
            'password' => Hash::make('akuadmin'),
            'role' => 'admin',
        ]);
    }
}
