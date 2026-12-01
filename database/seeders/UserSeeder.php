<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Administrator CineTix',
                'username' => 'admin',
                'email' => 'admin@cinetix.local',
                'password' => Hash::make('Admin1234*'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Budi Santoso',
                'username' => 'budi',
                'email' => 'budi@mail.com',
                'password' => Hash::make('User1234*'),
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Siti Rahma',
                'username' => 'siti',
                'email' => 'siti@mail.com',
                'password' => Hash::make('User1234*'),
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}