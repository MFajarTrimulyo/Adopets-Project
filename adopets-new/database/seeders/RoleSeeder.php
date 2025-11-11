<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        DB::table('roles')->insert([
            ['name_role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name_role' => 'employee', 'created_at' => $now, 'updated_at' => $now],
            ['name_role' => 'user', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
