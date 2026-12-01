<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('studios')->insert([
            ['id' => 1, 'studio_name' => 'Studio 1', 'studio_type' => 'Regular', 'total_rows' => 5, 'seats_per_row' => 8],
            ['id' => 2, 'studio_name' => 'Studio 2', 'studio_type' => 'Regular', 'total_rows' => 5, 'seats_per_row' => 8],
            ['id' => 3, 'studio_name' => 'Studio 3', 'studio_type' => 'Premiere', 'total_rows' => 4, 'seats_per_row' => 6],
        ]);
    }
}