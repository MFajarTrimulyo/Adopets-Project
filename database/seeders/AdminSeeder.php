<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id_user' => 'USR00',
                'name' => 'Admin Adopets',
                'email' => 'admin@gmail.com',
                'username' => 'adminadopets',
                'telp_number' => '081234567890',
                'address' => 'Universitas Negeri Malang',
                'fk_role' => 1,
                'password' => bcrypt('admin777111'),
            ],
            [
                'id_user' => 'USR01',
                'name' => 'Dummy Petugas Adopets',
                'email' => 'dummy@gmail.com',
                'username' => 'dummypetugas',
                'telp_number' => '089876543210',
                'address' => 'UM',
                'fk_role' => 2,
                'password' => bcrypt('dummy777111'),
            ],
        ]);
    }
}
