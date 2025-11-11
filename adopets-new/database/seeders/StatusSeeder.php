<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $statuses = [
            // Status untuk Pets (Hewan)
            ['name_status' => 'Available', 'name_table' => 'pets', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'Pending Adoption', 'name_table' => 'pets', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'Adopted', 'name_table' => 'pets', 'created_at' => $now, 'updated_at' => $now],

            // Status untuk Adoptions (Pengajuan Adopsi)
            ['name_status' => 'Pending', 'name_table' => 'adoptions', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'Approved', 'name_table' => 'adoptions', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'Rejected', 'name_table' => 'adoptions', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'Completed', 'name_table' => 'adoptions', 'created_at' => $now, 'updated_at' => $now],

            // Status untuk Reports (Laporan Hewan Terlantar)
            ['name_status' => 'Waiting', 'name_table' => 'reports', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'In Progress', 'name_table' => 'reports', 'created_at' => $now, 'updated_at' => $now],
            ['name_status' => 'Resolved', 'name_table' => 'reports', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('statuses')->insert($statuses);
    }
}
