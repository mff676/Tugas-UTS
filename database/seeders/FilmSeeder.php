<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('films')->insert([
            [
                'id' => 1,
                'title' => 'Interstellar: Horizon',
                'genre' => 'Sci-Fi, Adventure',
                'duration_minutes' => 169,
                'age_rating' => '13+',
                'synopsis' => 'Tim penjelajah luar angkasa melewati lubang cacing demi mencari planet baru bagi kelangsungan hidup umat manusia.',
                'poster_url' => 'poster_interstellar.jpg',
                'status' => 'now_playing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'title' => 'Laskar Malam',
                'genre' => 'Action, Thriller',
                'duration_minutes' => 124,
                'age_rating' => '17+',
                'synopsis' => 'Seorang mantan agen rahasia harus melindungi saksi kunci dari sindikat kriminal dalam satu malam penuh ketegangan di Jakarta.',
                'poster_url' => 'poster_laskar.jpg',
                'status' => 'now_playing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'title' => 'Senja di Braga',
                'genre' => 'Drama, Romance',
                'duration_minutes' => 112,
                'age_rating' => 'SU',
                'synopsis' => 'Dua arsitek muda dengan visi berlawanan bertemu kembali saat merestorasi gedung bersejarah di Bandung.',
                'poster_url' => 'poster_braga.jpg',
                'status' => 'now_playing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'title' => 'Cyber Protocol 2099',
                'genre' => 'Sci-Fi, Action',
                'duration_minutes' => 138,
                'age_rating' => '13+',
                'synopsis' => 'Di kota metropolis masa depan, seorang peretas menemukan konspirasi AI yang mengendalikan sistem keamanan nasional.',
                'poster_url' => 'poster_cyber.jpg',
                'status' => 'coming_soon',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}