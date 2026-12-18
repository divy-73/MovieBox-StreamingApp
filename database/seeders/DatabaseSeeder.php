<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 5 Sample Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@moviebox.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Regular User',
            'email' => 'user@moviebox.id',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        if (class_exists(\Faker\Factory::class)) {
            User::factory(3)->create();
        }

        // 10 Movies
        $movies = [
            ['title' => 'Maatrubhumi', 'language' => 'Hindi', 'type' => 'Movie', 'category' => 'New Uploaded', 'cast' => 'Salman Khan', 'genre' => 'Drama'],
            ['title' => 'Bhooth Bangla', 'language' => 'Hindi', 'type' => 'Movie', 'category' => 'Upcoming', 'cast' => 'Akshay Kumar', 'genre' => 'Comedy Horror', 'release_date' => '2026-10-31'],
            ['title' => 'The Drama', 'language' => 'English', 'type' => 'Movie', 'category' => 'New Uploaded', 'cast' => 'Robert Pattinson, Zendaya', 'genre' => 'Drama'],
            ['title' => 'Super Mario Galaxy Movie', 'language' => 'English', 'type' => 'Movie', 'category' => 'Upcoming', 'cast' => 'Chris Pratt', 'genre' => 'Animation', 'release_date' => '2026-12-25'],
            ['title' => 'Mardaani 3', 'language' => 'Hindi', 'type' => 'Movie', 'category' => 'New Uploaded', 'cast' => 'Rani Mukerji', 'genre' => 'Action'],
            ['title' => 'Avengers: Doomsday', 'language' => 'English', 'type' => 'Movie', 'category' => 'Upcoming', 'cast' => 'Robert Downey Jr.', 'genre' => 'Action', 'release_date' => '2026-05-01'],
            ['title' => 'Toy Story 5', 'language' => 'English', 'type' => 'Movie', 'category' => 'Upcoming', 'cast' => 'Tom Hanks', 'genre' => 'Animation', 'release_date' => '2026-06-19'],
            ['title' => 'Inception', 'language' => 'English', 'type' => 'Movie', 'category' => 'Best of All Time', 'cast' => 'Leonardo DiCaprio', 'genre' => 'Sci-Fi'],
            ['title' => '3 Idiots', 'language' => 'Hindi', 'type' => 'Movie', 'category' => 'Best of All Time', 'cast' => 'Aamir Khan', 'genre' => 'Comedy'],
            ['title' => 'The Dark Knight', 'language' => 'English', 'type' => 'Movie', 'category' => 'Best of All Time', 'cast' => 'Christian Bale', 'genre' => 'Action'],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }

        // 10 Web Series
        $series = [
            ['title' => 'Mirzapur Season 4', 'language' => 'Hindi', 'type' => 'Web Series', 'category' => 'Upcoming', 'cast' => 'Pankaj Tripathi', 'genre' => 'Crime', 'release_date' => '2026-08-15'],
            ['title' => 'Panchayat Season 5', 'language' => 'Hindi', 'type' => 'Web Series', 'category' => 'Upcoming', 'cast' => 'Jitendra Kumar', 'genre' => 'Comedy', 'release_date' => '2026-04-20'],
            ['title' => 'Daredevil: Born Again', 'language' => 'English', 'type' => 'Web Series', 'category' => 'New Uploaded', 'cast' => 'Charlie Cox', 'genre' => 'Action'],
            ['title' => 'Gullak Season 5', 'language' => 'Hindi', 'type' => 'Web Series', 'category' => 'New Uploaded', 'cast' => 'Jameel Khan', 'genre' => 'Family'],
            ['title' => 'Stranger Things S5', 'language' => 'English', 'type' => 'Web Series', 'category' => 'Upcoming', 'cast' => 'Millie Bobby Brown', 'genre' => 'Sci-Fi', 'release_date' => '2026-07-01'],
            ['title' => 'Sacred Games', 'language' => 'Hindi', 'type' => 'Web Series', 'category' => 'Best of All Time', 'cast' => 'Saif Ali Khan', 'genre' => 'Crime'],
            ['title' => 'Breaking Bad', 'language' => 'English', 'type' => 'Web Series', 'category' => 'Best of All Time', 'cast' => 'Bryan Cranston', 'genre' => 'Crime'],
            ['title' => 'The Boys S4', 'language' => 'English', 'type' => 'Web Series', 'category' => 'New Uploaded', 'cast' => 'Karl Urban', 'genre' => 'Action'],
            ['title' => 'Kota Factory', 'language' => 'Hindi', 'type' => 'Web Series', 'category' => 'Best of All Time', 'cast' => 'Jitendra Kumar', 'genre' => 'Drama'],
            ['title' => 'The Crown', 'language' => 'English', 'type' => 'Web Series', 'category' => 'Best of All Time', 'cast' => 'Claire Foy', 'genre' => 'History'],
        ];

        foreach ($series as $s) {
            Movie::create($s);
        }
    }
}
