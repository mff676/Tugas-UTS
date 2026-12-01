<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('schedules')->insert([
            ['id' => 1, 'film_id' => 1, 'studio_id' => 1, 'show_date' => '2026-12-05', 'show_time' => '14:00:00', 'ticket_price' => 45000],
            ['id' => 2, 'film_id' => 1, 'studio_id' => 1, 'show_date' => '2026-12-05', 'show_time' => '19:00:00', 'ticket_price' => 50000],
            ['id' => 3, 'film_id' => 2, 'studio_id' => 3, 'show_date' => '2026-12-05', 'show_time' => '16:30:00', 'ticket_price' => 75000],
            ['id' => 4, 'film_id' => 3, 'studio_id' => 2, 'show_date' => '2026-12-05', 'show_time' => '15:00:00', 'ticket_price' => 45000],
            ['id' => 5, 'film_id' => 2, 'studio_id' => 2, 'show_date' => '2026-12-06', 'show_time' => '20:00:00', 'ticket_price' => 50000],
        ]);
    }
}