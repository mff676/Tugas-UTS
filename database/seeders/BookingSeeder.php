<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bookings')->insert([
            [
                'id' => 1,
                'booking_code' => 'TIX-20261205-001',
                'user_id' => 2,
                'schedule_id' => 1,
                'total_seats' => 2,
                'total_price' => 90000,
                'status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'booking_code' => 'TIX-20261205-002',
                'user_id' => 3,
                'schedule_id' => 1,
                'total_seats' => 3,
                'total_price' => 135000,
                'status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'booking_code' => 'TIX-20261205-003',
                'user_id' => 2,
                'schedule_id' => 3,
                'total_seats' => 2,
                'total_price' => 150000,
                'status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('booking_seats')->insert([
            ['booking_id' => 1, 'schedule_id' => 1, 'seat_number' => 'A3'],
            ['booking_id' => 1, 'schedule_id' => 1, 'seat_number' => 'A4'],
            ['booking_id' => 2, 'schedule_id' => 1, 'seat_number' => 'B4'],
            ['booking_id' => 2, 'schedule_id' => 1, 'seat_number' => 'B5'],
            ['booking_id' => 2, 'schedule_id' => 1, 'seat_number' => 'B6'],
            ['booking_id' => 3, 'schedule_id' => 3, 'seat_number' => 'C2'],
            ['booking_id' => 3, 'schedule_id' => 3, 'seat_number' => 'C3'],
        ]);
    }
}