<?php

namespace Database\Seeders;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoCinemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cinema = Cinema::firstOrCreate(
            ['slug' => 'starcineplex-jakarta'],
            [
                'name' => 'Star Cineplex',
                'city' => 'Jakarta',
                'address' => 'Jl. Sudirman No. 88',
                'map_url' => 'https://maps.google.com',
            ]
        );

        $studio = Studio::firstOrCreate(
            ['cinema_id' => $cinema->id, 'name' => 'Studio 1'],
            [
                'seat_rows' => 6,
                'seat_columns' => 8,
                'seat_total' => 48,
            ]
        );

        $movies = [
            [
                'title' => 'Galactic Siege',
                'genre' => 'Sci-Fi',
                'duration' => 122,
                'age_rating' => '13+',
                'synopsis' => 'Pasukan bumi bertarung melawan invasi armada antarbintang dalam pertempuran terakhir.',
                'status' => 'now_showing',
                'release_date' => Carbon::now()->subDays(5)->toDateString(),
                'director' => 'Rafi Prasetyo',
                'cast' => 'Alya Putri, Bima Candra, Nanda Wijaya',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'title' => 'City of Echoes',
                'genre' => 'Thriller',
                'duration' => 108,
                'age_rating' => '17+',
                'synopsis' => 'Seorang jurnalis membongkar misteri hilangnya warga yang terkait jaringan bawah tanah.',
                'status' => 'upcoming',
                'release_date' => Carbon::now()->addDays(10)->toDateString(),
                'director' => 'Dewi Santika',
                'cast' => 'Raka Mahendra, Sinta Lestari',
                'trailer_url' => 'https://www.youtube.com/watch?v=FTQbiNvZqaY',
            ],
        ];

        foreach ($movies as $item) {
            $movie = Movie::firstOrCreate(
                ['slug' => Str::slug($item['title'])],
                array_merge($item, ['poster' => null, 'is_active' => true, 'slug' => Str::slug($item['title'])])
            );

            if ($movie->status === 'now_showing') {
                for ($i = 0; $i < 3; $i++) {
                    Schedule::firstOrCreate(
                        [
                            'movie_id' => $movie->id,
                            'studio_id' => $studio->id,
                            'show_date' => Carbon::now()->addDays($i)->toDateString(),
                            'show_time' => '19:00:00',
                        ],
                        [
                            'price' => 50000,
                        ]
                    );
                }
            }
        }

        Promo::firstOrCreate(
            ['code' => 'HEMAT10'],
            [
                'title' => 'Diskon 10%',
                'description' => 'Diskon untuk pembelian tiket online',
                'type' => 'percent',
                'amount' => 10,
                'max_discount' => 20000,
                'min_purchase' => 50000,
                'starts_at' => Carbon::now()->subDay(),
                'ends_at' => Carbon::now()->addDays(30),
                'is_active' => true,
            ]
        );
    }
}
