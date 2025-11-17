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
            'id_user' => 'USR00001',
            'name' => 'Admin Adopets',
            'email' => 'muhammadfajar7172@gmail.com',
            'username' => 'adminadopets',
            'telp_number' => '0881036335537',
            'address' => 'Universitas Negeri Malang',
            'fk_role' => 1,
            'password' => bcrypt('admin27172'),
        ]);
    }
}
