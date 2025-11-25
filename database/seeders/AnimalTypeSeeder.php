<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnimalTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        DB::table('animal_types')->insert([
            [
                'foto' => 'images/kucing-kategori.jpg', 
                'name_type' => 'Kucing', 
                'created_at' => $now, 
                'updated_at' => $now
            ],
            [
                'foto' => 'images/anjing-kategori.jpg', 
                'name_type' => 'Anjing', 
                'created_at' => $now, 
                'updated_at' => $now],
            [
                'foto' => null, 
                'name_type' => 'Lainnya', 
                'created_at' => $now, 
                'updated_at' => $now],
        ]);
    }
}
