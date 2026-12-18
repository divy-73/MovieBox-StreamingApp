<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\User;
use App\Models\Watchlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usersData = array (
  0 => 
  array (
    'name' => 'Admin User',
    'email' => 'admin@moviebox.id',
    'role' => 'admin',
  ),
  1 => 
  array (
    'name' => 'Regular User',
    'email' => 'user@moviebox.id',
    'role' => 'user',
  ),
  2 => 
  array (
    'name' => 'Velma Collier',
    'email' => 'ukulas@example.net',
    'role' => 'user',
  ),
  3 => 
  array (
    'name' => 'Terrell Powlowski',
    'email' => 'americo13@example.com',
    'role' => 'user',
  ),
  4 => 
  array (
    'name' => 'Genesis Hills',
    'email' => 'elna.crist@example.org',
    'role' => 'user',
  ),
  5 => 
  array (
    'name' => 'Divy Solanki',
    'email' => 'divy@gmail.com',
    'role' => 'user',
  ),
  6 => 
  array (
    'name' => 'aksh',
    'email' => 'akshsoni75@gmial.com',
    'role' => 'user',
  ),
  7 => 
  array (
    'name' => 'Dev joshi',
    'email' => 'dev@gmail.com',
    'role' => 'user',
  ),
  8 => 
  array (
    'name' => 'Aarav Mehta',
    'email' => 'aarav.test@moviebox.id',
    'role' => 'user',
  ),
  9 => 
  array (
    'name' => 'Priya Sharma',
    'email' => 'priya.test@moviebox.id',
    'role' => 'user',
  ),
  10 => 
  array (
    'name' => 'Rohan Verma',
    'email' => 'rohan.test@moviebox.id',
    'role' => 'user',
  ),
  11 => 
  array (
    'name' => 'Aarav Mehta',
    'email' => 'aarav@moviebox.id',
    'role' => 'user',
  ),
  12 => 
  array (
    'name' => 'Priya Sharma',
    'email' => 'priya@moviebox.id',
    'role' => 'user',
  ),
  13 => 
  array (
    'name' => 'Rohan Verma',
    'email' => 'rohan@moviebox.id',
    'role' => 'user',
  ),
  14 => 
  array (
    'name' => 'Neha Kapoor',
    'email' => 'neha@moviebox.id',
    'role' => 'user',
  ),
  15 => 
  array (
    'name' => 'Kabir Patel',
    'email' => 'kabir@moviebox.id',
    'role' => 'user',
  ),
);
        $userMap = [];
        foreach ($usersData as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'role' => $u['role'],
                ]
            );
            $userMap[$u['email']] = $user->id;
        }

        $moviesData = array (
  0 => 
  array (
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'Romantic Tragedy,Drama',
    'cast' => 'Ranveer Singh,Deepika Padukone',
    'description' => 'Goliyon Ki Raasleela Ram-Leela is a tragic romance about two star-crossed lovers from warring Gujarati clans who fall in love and choose death over a life apart, ultimately forcing their families to end a 500-year feud',
    'poster_url' => '/storage/posters/n5T3c9zzTUvqXPYVfFixzEvLACANdN0GWbMN9D0L.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=YQPfeinXxcA',
    'release_date' => '2025-05-01',
    'is_featured' => false,
  ),
  1 => 
  array (
    'title' => 'Animal',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'Action, Crime, Fantasy',
    'cast' => 'Ranveer kapoor ,Rashmika mandanna',
    'description' => 'A fiercely devoted son turns into a violent, cold-blooded "animal" to take brutal revenge on those who attempted to assassinate his emotionally distant father',
    'poster_url' => '/storage/posters/7F8DKlshFTb28hq7aD65j37A5kNMFn6DmLpJ8elo.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=WuH9ahB-68Q',
    'release_date' => '2026-10-31',
    'is_featured' => false,
  ),
  2 => 
  array (
    'title' => 'Oppenheimer',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'Epic Biographical Thriller Drama',
    'cast' => 'Cillian Murphy, Emily Blunt, Robert Downey Jr',
    'description' => 'A brilliant physicist, J. Robert Oppenheimer, leads the top-secret Manhattan Project to develop the first atomic bomb during WWII, only to be haunted by the world-altering ethical consequences of his creation',
    'poster_url' => '/storage/posters/oGmcjyjGJR0mBimEJ0b69dLF2hXftvVdEfwzn59d.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=uYPbbksJxIg&t=43s',
    'release_date' => '2025-09-10',
    'is_featured' => false,
  ),
  3 => 
  array (
    'title' => 'Mahavatar Narsimha',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'Upcoming',
    'genre' => 'Animation',
    'cast' => 'Lord Narsimha,Prahlad',
    'description' => 'Lord Vishnu manifests as the fierce half-lion, half-man Narsimha to protect his young devotee Prahlad by defeating the arrogant demon king Hiranyakashipu at twilight on a doorstep, respecting all conditions of the demon\'s boon',
    'poster_url' => '/storage/posters/wEc5ywUjUMyy4pfEi3PPgywJ4vKpoZ7OurTnsptb.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=wbZ0SAeCXo4',
    'release_date' => '2026-12-25',
    'is_featured' => true,
  ),
  4 => 
  array (
    'title' => 'The Bengal files',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'political drama, Real history, thriller',
    'cast' => 'Simrat kaur',
    'description' => 'The 2025 film The Bengal Files depicts the 1946 Direct Action Day and Noakhali riots, focusing on the violence against Hindus as a long-suppressed, systemic genocide',
    'poster_url' => '/storage/posters/LUkCPrUa7lkuc43itlkpDSlx1Xis9Rbeqj6iDJnN.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=3MfsZFAeNO8',
    'release_date' => '2026-04-20',
    'is_featured' => true,
  ),
  5 => 
  array (
    'title' => 'Avengers: Doomsday',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'Upcoming',
    'genre' => 'Action',
    'cast' => 'Robert Downey Jr.',
    'description' => 'Earth\'s mightiest heroes reunite to face an unprecedented multiversal threat led by Doctor Doom.',
    'poster_url' => '/storage/posters/Iogt0VxSgG9fR7gw1TmWwU9MGr6wyeDhyMdHHCSJ.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=x_MXZBmKJ4Y',
    'release_date' => '2026-05-01',
    'is_featured' => false,
  ),
  6 => 
  array (
    'title' => 'Toy Story 5',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'Upcoming',
    'genre' => 'Animation',
    'cast' => 'Tom Hanks',
    'description' => 'Woody, Buzz, and the gang encounter a new era of playtime when technology challenges classic toys.',
    'poster_url' => '/storage/posters/7i3Ap34EECUfVzyB03o7jqPxlxfqq2rPpaO2FPtt.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=GGBgf8dcgyY',
    'release_date' => '2026-06-19',
    'is_featured' => false,
  ),
  7 => 
  array (
    'title' => 'Inception',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'Best of All Time',
    'genre' => 'Sci-Fi',
    'cast' => 'Leonardo DiCaprio',
    'description' => 'A skilled thief who steals secrets from within dreams is tasked with planting an idea into a target\'s subconscious, navigating multiple dream layers while haunted by his own tragic past',
    'poster_url' => '/storage/posters/Uty0Skd82qFXlVUMcA9SN2n7nWq5ToBu558M0fC6.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=7hzSVf9Oeb0',
    'release_date' => '2025-02-20',
    'is_featured' => false,
  ),
  8 => 
  array (
    'title' => '3 Idiots',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'Best of All Time',
    'genre' => 'Comedy',
    'cast' => 'Aamir Khan',
    'description' => 'Three engineering students navigate the high-pressure Indian education system, learning that true success comes from pursuing passion and excellence rather than conforming to rigid societal expectations',
    'poster_url' => '/storage/posters/T5xkLOZKaHmAfhzZjk4IIsxYq3lM8OeYH4apMY0G.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=oasrHFNSoTM',
    'release_date' => '2025-10-04',
    'is_featured' => false,
  ),
  9 => 
  array (
    'title' => 'The Dark Knight',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'Best of All Time',
    'genre' => 'Action',
    'cast' => 'Christian Bale',
    'description' => 'Batman must accept the ultimate psychological and physical test when the chaotic Joker emerges to plunge Gotham City into anarchy',
    'poster_url' => '/storage/posters/Zl0rUWYgoterFHFC2z6CQrHb6K8M6j0U98y2pC2J.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=z5Humz3ONgk',
    'release_date' => '2026-02-23',
    'is_featured' => false,
  ),
  10 => 
  array (
    'title' => 'Mirzapur Season 4',
    'language' => 'Hindi',
    'type' => 'Web Series',
    'category' => 'Upcoming',
    'genre' => 'Crime',
    'cast' => 'Pankaj Tripathi',
    'description' => 'The battle for the throne of Mirzapur intensifies as old alliances fracture and new rivals rise.',
    'poster_url' => '/posters/Mirzapur Season 4.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=33o3s4Vs4Sw',
    'release_date' => '2026-08-15',
    'is_featured' => false,
  ),
  11 => 
  array (
    'title' => 'Panchayat Season 5',
    'language' => 'Hindi',
    'type' => 'Web Series',
    'category' => 'Upcoming',
    'genre' => 'Comedy',
    'cast' => 'Jitendra Kumar',
    'description' => 'Abhishek returns to Phulera village navigating local politics, quirky villagers, and unexpected friendships.',
    'poster_url' => '/posters/Panchayat Season 5.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=mojZJ7oeD_g',
    'release_date' => '2026-04-20',
    'is_featured' => false,
  ),
  12 => 
  array (
    'title' => 'Daredevil: Born Again',
    'language' => 'English',
    'type' => 'Web Series',
    'category' => 'New Uploaded',
    'genre' => 'Action',
    'cast' => 'Charlie Cox',
    'description' => 'Matt Murdock fights for justice inside and outside the courtroom as Wilson Fisk\'s influence grows.',
    'poster_url' => '/storage/posters/rXUyKifhk72dte0PPwszQRdNCCsllNQtu1vWdfEX.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=U1MqJBVn8Rk',
    'release_date' => '2025-02-10',
    'is_featured' => false,
  ),
  13 => 
  array (
    'title' => 'Heeramandi Season 1',
    'language' => 'Hindi',
    'type' => 'Web Series',
    'category' => 'New Uploaded',
    'genre' => 'Historical Drama,Musical Period Drama',
    'cast' => 'Manisha Koirala, Sonakshi Sinha,Richa Chadha, Sanjeeda Sheikh',
    'description' => 'Set in the 1940s in Lahore’s notorious red-light district of Heera Mandi, the story explores the lives, power struggles, and rivalries of elite tawaifs',
    'poster_url' => '/storage/posters/zA2NCjala3smoBtKx4ZvjUSBcdAhtC5sj7YdXzg3.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=0O0tRT3iwQo',
    'release_date' => '2026-03-04',
    'is_featured' => true,
  ),
  14 => 
  array (
    'title' => 'Stranger Things S5',
    'language' => 'English',
    'type' => 'Web Series',
    'category' => 'Upcoming',
    'genre' => 'Sci-Fi',
    'cast' => 'Millie Bobby Brown',
    'description' => 'Hawkins faces its final, deadliest confrontation against the Upside Down as the group unites one last time.',
    'poster_url' => '/storage/posters/OubJzx72PRTNFElIYSFykRBlTr736EUoSkxpgLiU.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=b9EkMc79ZSU',
    'release_date' => '2026-07-01',
    'is_featured' => false,
  ),
  15 => 
  array (
    'title' => 'Sacred Games',
    'language' => 'Hindi',
    'type' => 'Web Series',
    'category' => 'Best of All Time',
    'genre' => 'Crime',
    'cast' => 'Saif Ali Khan',
    'description' => 'A troubled Mumbai police officer uncovers a sprawling conspiracy linking politics, crime, and a missing gangster.',
    'poster_url' => '/posters/Sacred Games.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=A-v8VQhDw-8',
    'release_date' => NULL,
    'is_featured' => false,
  ),
  16 => 
  array (
    'title' => 'Breaking Bad',
    'language' => 'English',
    'type' => 'Web Series',
    'category' => 'Best of All Time',
    'genre' => 'Crime',
    'cast' => 'Bryan Cranston',
    'description' => 'A high school chemistry teacher diagnosed with terminal cancer turns to cooking meth to secure his family\'s future.',
    'poster_url' => '/storage/posters/wVatroGhylSnMnAg7TcIG15jr4qgn5N7c0sWctNs.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=LVsO309kEkI',
    'release_date' => '2025-02-10',
    'is_featured' => false,
  ),
  17 => 
  array (
    'title' => 'The Boys S4',
    'language' => 'English',
    'type' => 'Web Series',
    'category' => 'New Uploaded',
    'genre' => 'Action',
    'cast' => 'Karl Urban',
    'description' => 'A vigilante squad takes on corrupt superheroes who abuse their fame and powers behind corporate smiles.',
    'poster_url' => '/storage/posters/mZ02Rxb66ca5pnQ36YoWm3sPPffZNUHldamJHrxT.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=MdYSi6r3Z6E',
    'release_date' => '2026-04-20',
    'is_featured' => false,
  ),
  18 => 
  array (
    'title' => 'Kota Factory',
    'language' => 'Hindi',
    'type' => 'Web Series',
    'category' => 'Best of All Time',
    'genre' => 'Drama',
    'cast' => 'Jitendra Kumar',
    'description' => 'Students in Kota balance intense academic pressure, coaching culture, and friendship while chasing IIT dreams.',
    'poster_url' => '/posters/Kota Factory.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=Vl0XyB2wmbU',
    'release_date' => NULL,
    'is_featured' => false,
  ),
  19 => 
  array (
    'title' => 'The Crown',
    'language' => 'English',
    'type' => 'Web Series',
    'category' => 'Best of All Time',
    'genre' => 'History',
    'cast' => 'Claire Foy',
    'description' => 'A sweeping drama chronicling the reign of Queen Elizabeth II and the political rivalries shaping modern Britain.',
    'poster_url' => '/posters/The Crown.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=JWtnJjn6ng0',
    'release_date' => NULL,
    'is_featured' => false,
  ),
  20 => 
  array (
    'title' => 'Dhurandhar',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'Action, Adventure, Fantasy',
    'cast' => 'Ranveer Singh , Sanjay datt, aksjay khanna',
    'description' => 'revenge saga following Hamza Ali Mazhari, an Indian spy infiltrating Karachi’s Lyari underworld to dismantle terror networks while navigating love, betrayal, and personal vengeance.',
    'poster_url' => '/storage/posters/JmoHVU1LoRE3Al8A5lKBOAZfkimYik9v1K1huKbK.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=BKOVzHcjEIo',
    'release_date' => '2026-03-14',
    'is_featured' => true,
  ),
  21 => 
  array (
    'title' => 'Interstellar',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'Best of All Time',
    'genre' => 'Sci-Fi, Drama',
    'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain',
    'description' => 'When Earth becomes uninhabitable, a team of explorers travels through a wormhole in space in an attempt to ensure humanity\'s survival.',
    'poster_url' => '/posters/Interstellar.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
    'release_date' => '2014-11-07',
    'is_featured' => false,
  ),
  22 => 
  array (
    'title' => 'Jawan',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'Action, Thriller',
    'cast' => 'Shah Rukh Khan, Nayanthara, Vijay Sethupathi',
    'description' => 'A prison warden embarks on a high-stakes mission to rectify the wrongs in society while confronting a ruthless arms dealer from his past.',
    'poster_url' => '/posters/Jawan.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=COW9jjklZcQ',
    'release_date' => '2023-09-07',
    'is_featured' => false,
  ),
  23 => 
  array (
    'title' => 'Dangal',
    'language' => 'Hindi',
    'type' => 'Movie',
    'category' => 'Best of All Time',
    'genre' => 'Drama, Sports',
    'cast' => 'Aamir Khan, Fatima Sana Shaikh, Sanya Malhotra',
    'description' => 'Former wrestler Mahavir Singh Phogat trains his daughters Geeta and Babita to become India\'s first world-class female wrestlers.',
    'poster_url' => '/posters/Dangal.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=x_7YlGv9u1g',
    'release_date' => '2016-12-23',
    'is_featured' => false,
  ),
  24 => 
  array (
    'title' => 'Dune: Part Two',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'New Uploaded',
    'genre' => 'Sci-Fi, Adventure',
    'cast' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson',
    'description' => 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family.',
    'poster_url' => '/posters/Dune - Part Two.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=Way2yiv-kJw',
    'release_date' => '2024-03-01',
    'is_featured' => false,
  ),
  25 => 
  array (
    'title' => 'Parasite',
    'language' => 'English',
    'type' => 'Movie',
    'category' => 'Best of All Time',
    'genre' => 'Thriller, Drama',
    'cast' => 'Song Kang-ho, Lee Sun-kyun, Cho Yeo-jeong',
    'description' => 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.',
    'poster_url' => '/posters/Parasite.jpg',
    'video_url' => 'https://www.youtube.com/watch?v=isOGD_7hNIY',
    'release_date' => '2019-05-30',
    'is_featured' => false,
  ),
);
        $movieMap = [];
        foreach ($moviesData as $m) {
            $movie = Movie::updateOrCreate(['title' => $m['title']], $m);
            $movieMap[$m['title']] = $movie->id;
        }

        if (Rating::count() === 0) {
            foreach (array (
  0 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Dhurandhar',
    'rating' => 5,
  ),
  1 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'rating' => 5,
  ),
  2 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Animal',
    'rating' => 5,
  ),
  3 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'The Dark Knight',
    'rating' => 4,
  ),
  4 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Oppenheimer',
    'rating' => 5,
  ),
  5 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Breaking Bad',
    'rating' => 4,
  ),
  6 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Dhurandhar',
    'rating' => 5,
  ),
  7 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Mahavatar Narsimha',
    'rating' => 5,
  ),
  8 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'The Bengal files',
    'rating' => 5,
  ),
  9 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'The Bengal files',
    'rating' => 4,
  ),
  10 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Avengers: Doomsday',
    'rating' => 4,
  ),
  11 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Avengers: Doomsday',
    'rating' => 5,
  ),
  12 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Toy Story 5',
    'rating' => 5,
  ),
  13 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Mirzapur Season 4',
    'rating' => 4,
  ),
  14 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Panchayat Season 5',
    'rating' => 4,
  ),
  15 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Panchayat Season 5',
    'rating' => 5,
  ),
  16 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Daredevil: Born Again',
    'rating' => 5,
  ),
  17 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Daredevil: Born Again',
    'rating' => 4,
  ),
  18 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Heeramandi Season 1',
    'rating' => 4,
  ),
  19 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'The Boys S4',
    'rating' => 5,
  ),
  20 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Kota Factory',
    'rating' => 5,
  ),
  21 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Kota Factory',
    'rating' => 4,
  ),
  22 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'The Crown',
    'rating' => 4,
  ),
  23 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'The Crown',
    'rating' => 5,
  ),
  24 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'rating' => 5,
  ),
  25 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'rating' => 4,
  ),
  26 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'rating' => 5,
  ),
  27 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'rating' => 3,
  ),
  28 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Animal',
    'rating' => 4,
  ),
  29 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Animal',
    'rating' => 5,
  ),
  30 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Animal',
    'rating' => 3,
  ),
  31 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Animal',
    'rating' => 2,
  ),
  32 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Oppenheimer',
    'rating' => 5,
  ),
  33 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Oppenheimer',
    'rating' => 5,
  ),
  34 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Oppenheimer',
    'rating' => 5,
  ),
  35 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Oppenheimer',
    'rating' => 4,
  ),
  36 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Mahavatar Narsimha',
    'rating' => 5,
  ),
  37 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Mahavatar Narsimha',
    'rating' => 4,
  ),
  38 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Mahavatar Narsimha',
    'rating' => 4,
  ),
  39 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Bengal files',
    'rating' => 4,
  ),
  40 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Bengal files',
    'rating' => 3,
  ),
  41 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'The Bengal files',
    'rating' => 4,
  ),
  42 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Avengers: Doomsday',
    'rating' => 5,
  ),
  43 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Avengers: Doomsday',
    'rating' => 5,
  ),
  44 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Avengers: Doomsday',
    'rating' => 4,
  ),
  45 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Avengers: Doomsday',
    'rating' => 5,
  ),
  46 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Toy Story 5',
    'rating' => 4,
  ),
  47 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Toy Story 5',
    'rating' => 4,
  ),
  48 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Toy Story 5',
    'rating' => 3,
  ),
  49 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Inception',
    'rating' => 5,
  ),
  50 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Inception',
    'rating' => 5,
  ),
  51 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Inception',
    'rating' => 5,
  ),
  52 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Inception',
    'rating' => 4,
  ),
  53 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Inception',
    'rating' => 5,
  ),
  54 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => '3 Idiots',
    'rating' => 5,
  ),
  55 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => '3 Idiots',
    'rating' => 5,
  ),
  56 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => '3 Idiots',
    'rating' => 4,
  ),
  57 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => '3 Idiots',
    'rating' => 5,
  ),
  58 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Dark Knight',
    'rating' => 5,
  ),
  59 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Dark Knight',
    'rating' => 5,
  ),
  60 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'The Dark Knight',
    'rating' => 5,
  ),
  61 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'The Dark Knight',
    'rating' => 4,
  ),
  62 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Mirzapur Season 4',
    'rating' => 4,
  ),
  63 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Mirzapur Season 4',
    'rating' => 5,
  ),
  64 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Mirzapur Season 4',
    'rating' => 3,
  ),
  65 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Mirzapur Season 4',
    'rating' => 4,
  ),
  66 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Panchayat Season 5',
    'rating' => 5,
  ),
  67 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Panchayat Season 5',
    'rating' => 5,
  ),
  68 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Panchayat Season 5',
    'rating' => 4,
  ),
  69 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Daredevil: Born Again',
    'rating' => 4,
  ),
  70 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Daredevil: Born Again',
    'rating' => 5,
  ),
  71 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Daredevil: Born Again',
    'rating' => 4,
  ),
  72 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Heeramandi Season 1',
    'rating' => 4,
  ),
  73 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Heeramandi Season 1',
    'rating' => 3,
  ),
  74 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Heeramandi Season 1',
    'rating' => 5,
  ),
  75 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Heeramandi Season 1',
    'rating' => 3,
  ),
  76 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Stranger Things S5',
    'rating' => 5,
  ),
  77 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Stranger Things S5',
    'rating' => 4,
  ),
  78 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Stranger Things S5',
    'rating' => 5,
  ),
  79 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Stranger Things S5',
    'rating' => 4,
  ),
  80 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Sacred Games',
    'rating' => 5,
  ),
  81 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Sacred Games',
    'rating' => 4,
  ),
  82 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Sacred Games',
    'rating' => 4,
  ),
  83 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Sacred Games',
    'rating' => 3,
  ),
  84 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Breaking Bad',
    'rating' => 5,
  ),
  85 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Breaking Bad',
    'rating' => 5,
  ),
  86 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Breaking Bad',
    'rating' => 5,
  ),
  87 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Breaking Bad',
    'rating' => 5,
  ),
  88 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Breaking Bad',
    'rating' => 4,
  ),
  89 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Boys S4',
    'rating' => 4,
  ),
  90 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Boys S4',
    'rating' => 5,
  ),
  91 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'The Boys S4',
    'rating' => 4,
  ),
  92 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'The Boys S4',
    'rating' => 3,
  ),
  93 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Kota Factory',
    'rating' => 5,
  ),
  94 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Kota Factory',
    'rating' => 4,
  ),
  95 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Kota Factory',
    'rating' => 5,
  ),
  96 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Crown',
    'rating' => 4,
  ),
  97 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Crown',
    'rating' => 4,
  ),
  98 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'The Crown',
    'rating' => 3,
  ),
  99 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'The Crown',
    'rating' => 5,
  ),
  100 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Dhurandhar',
    'rating' => 4,
  ),
  101 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dhurandhar',
    'rating' => 5,
  ),
  102 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Dhurandhar',
    'rating' => 4,
  ),
  103 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Interstellar',
    'rating' => 5,
  ),
  104 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Interstellar',
    'rating' => 5,
  ),
  105 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Interstellar',
    'rating' => 5,
  ),
  106 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Interstellar',
    'rating' => 4,
  ),
  107 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Interstellar',
    'rating' => 5,
  ),
  108 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Jawan',
    'rating' => 5,
  ),
  109 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Jawan',
    'rating' => 4,
  ),
  110 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Jawan',
    'rating' => 4,
  ),
  111 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Jawan',
    'rating' => 3,
  ),
  112 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Dangal',
    'rating' => 5,
  ),
  113 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Dangal',
    'rating' => 5,
  ),
  114 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dangal',
    'rating' => 4,
  ),
  115 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dangal',
    'rating' => 5,
  ),
  116 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Dune: Part Two',
    'rating' => 5,
  ),
  117 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Dune: Part Two',
    'rating' => 5,
  ),
  118 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dune: Part Two',
    'rating' => 4,
  ),
  119 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dune: Part Two',
    'rating' => 5,
  ),
  120 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Parasite',
    'rating' => 5,
  ),
  121 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Parasite',
    'rating' => 5,
  ),
  122 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Parasite',
    'rating' => 5,
  ),
  123 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Parasite',
    'rating' => 4,
  ),
) as $r) {
                if (isset($userMap[$r['email']], $movieMap[$r['title']])) {
                    Rating::updateOrCreate(
                        ['user_id' => $userMap[$r['email']], 'movie_id' => $movieMap[$r['title']]],
                        ['rating' => $r['rating']]
                    );
                }
            }
        }

        if (Comment::count() === 0) {
            foreach (array (
  0 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Dhurandhar',
    'content' => 'good',
  ),
  1 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Oppenheimer',
    'content' => 'good',
  ),
  2 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'The Dark Knight',
    'content' => 'good movie',
  ),
  3 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Oppenheimer',
    'content' => 'very good',
  ),
  4 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Oppenheimer',
    'content' => 'good 👍👌
but sone time feel slow pest movie',
  ),
  5 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Oppenheimer',
    'content' => 'very good movie Cillian Murphy acting was best',
  ),
  6 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Breaking Bad',
    'content' => 'it\'s very good movie 
worth the watch',
  ),
  7 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Breaking Bad',
    'content' => 'good movie',
  ),
  8 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Breaking Bad',
    'content' => '👍👍👌',
  ),
  9 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Dhurandhar',
    'content' => 'good movie',
  ),
  10 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Mahavatar Narsimha',
    'content' => 'Great soundtrack and memorable scenes. Highly recommended.',
  ),
  11 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Mahavatar Narsimha',
    'content' => 'Solid storyline with a really engaging buildup.',
  ),
  12 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'The Bengal files',
    'content' => 'Solid storyline with a really engaging buildup.',
  ),
  13 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'The Bengal files',
    'content' => 'Watched it over the weekend and it exceeded expectations.',
  ),
  14 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Avengers: Doomsday',
    'content' => 'Watched it over the weekend and it exceeded expectations.',
  ),
  15 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Mirzapur Season 4',
    'content' => 'Solid storyline with a really engaging buildup.',
  ),
  16 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Mirzapur Season 4',
    'content' => 'Watched it over the weekend and it exceeded expectations.',
  ),
  17 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Panchayat Season 5',
    'content' => 'Watched it over the weekend and it exceeded expectations.',
  ),
  18 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Panchayat Season 5',
    'content' => 'Loved the cinematography and pacing from start to finish.',
  ),
  19 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Daredevil: Born Again',
    'content' => 'Loved the cinematography and pacing from start to finish.',
  ),
  20 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'The Boys S4',
    'content' => 'Watched it over the weekend and it exceeded expectations.',
  ),
  21 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'The Boys S4',
    'content' => 'Loved the cinematography and pacing from start to finish.',
  ),
  22 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Kota Factory',
    'content' => 'Loved the cinematography and pacing from start to finish.',
  ),
  23 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Kota Factory',
    'content' => 'Strong performances by the lead cast — definitely worth watching.',
  ),
  24 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'The Crown',
    'content' => 'Strong performances by the lead cast — definitely worth watching.',
  ),
  25 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'content' => 'Deepika and Ranveer\'s chemistry and Sanjay Leela Bhansali\'s visuals are unforgettable.',
  ),
  26 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
    'content' => 'Every frame looks like a painting, and the folk music hits hard.',
  ),
  27 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Animal',
    'content' => 'Ranbir Kapoor\'s intensity carries the entire three-hour runtime effortlessly.',
  ),
  28 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Animal',
    'content' => 'Bold, raw action sequences with a thunderous background score.',
  ),
  29 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Oppenheimer',
    'content' => 'Christopher Nolan turned a historical biography into a gripping three-hour thriller.',
  ),
  30 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Oppenheimer',
    'content' => 'Cillian Murphy and Ludwig Goransson\'s score deserved every award.',
  ),
  31 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Mahavatar Narsimha',
    'content' => 'Powerful mythological storytelling with striking animation.',
  ),
  32 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Mahavatar Narsimha',
    'content' => 'The climax sequence gives absolute goosebumps.',
  ),
  33 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Bengal files',
    'content' => 'Hard-hitting historical drama that stays with you after the credits.',
  ),
  34 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Bengal files',
    'content' => 'Strong supporting cast and grounded direction.',
  ),
  35 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Avengers: Doomsday',
    'content' => 'Seeing Robert Downey Jr. return as Doctor Doom has the hype off the charts!',
  ),
  36 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Avengers: Doomsday',
    'content' => 'Cannot wait for this multiversal showdown on the big screen.',
  ),
  37 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Toy Story 5',
    'content' => 'Nostalgic and heartwarming — Pixar still knows how to bring Woody and Buzz to life.',
  ),
  38 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Toy Story 5',
    'content' => 'Fun premise pitting classic toys against modern tablets.',
  ),
  39 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Inception',
    'content' => 'The rotating hallway fight and layered dreams still blow my mind on rewatch.',
  ),
  40 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Inception',
    'content' => 'Hans Zimmer\'s Time elevates the ending to pure perfection.',
  ),
  41 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => '3 Idiots',
    'content' => 'Aamir Khan, R. Madhavan, and Sharman Joshi made college life timeless.',
  ),
  42 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => '3 Idiots',
    'content' => 'Laugh-out-loud comedy with a message every student needs to hear.',
  ),
  43 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Dark Knight',
    'content' => 'Heath Ledger\'s Joker remains the greatest villain performance in cinema.',
  ),
  44 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Dark Knight',
    'content' => 'Tight pacing, practical stunts, and an iconic interrogation scene.',
  ),
  45 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Mirzapur Season 4',
    'content' => 'Kaleen Bhaiya and Guddu Pandit\'s rivalry keeps escalating every season.',
  ),
  46 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Mirzapur Season 4',
    'content' => 'Gritty Purvanchal politics with sharp dialogue.',
  ),
  47 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Panchayat Season 5',
    'content' => 'Phulera village feels like home — simple, warm, and genuinely funny.',
  ),
  48 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Panchayat Season 5',
    'content' => 'Jitendra Kumar and Raghubir Yadav\'s timing is unmatched.',
  ),
  49 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Daredevil: Born Again',
    'content' => 'Charlie Cox and Vincent D\'Onofrio pick up right where the original series left off.',
  ),
  50 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Daredevil: Born Again',
    'content' => 'Brutal, grounded street-level action.',
  ),
  51 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Heeramandi Season 1',
    'content' => 'Opulent sets, intricate costumes, and classical music throughout.',
  ),
  52 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Heeramandi Season 1',
    'content' => 'Manisha Koirala and Sonakshi Sinha command every scene.',
  ),
  53 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Stranger Things S5',
    'content' => 'The final battle in Hawkins is shaping up to be epic.',
  ),
  54 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Stranger Things S5',
    'content' => '80s synth nostalgia mixed with high-stakes sci-fi horror.',
  ),
  55 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Sacred Games',
    'content' => 'Nawazuddin Siddiqui as Ganesh Gaitonde is iconic Indian television.',
  ),
  56 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Sacred Games',
    'content' => 'Dark, layered thriller that redefined Hindi web series.',
  ),
  57 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Breaking Bad',
    'content' => 'Walter White\'s transformation from teacher to Heisenberg is peak storytelling.',
  ),
  58 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Breaking Bad',
    'content' => 'Ozymandias is still the highest-rated episode for a reason.',
  ),
  59 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'The Boys S4',
    'content' => 'Karl Urban and Antony Starr bring chaotic energy to every episode.',
  ),
  60 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'The Boys S4',
    'content' => 'Satirical, unpredictable, and wildly entertaining.',
  ),
  61 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Kota Factory',
    'content' => 'Jeetu Bhaiya\'s mentorship scenes hit way too close to reality.',
  ),
  62 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Kota Factory',
    'content' => 'The monochrome visual style makes Kota feel raw and authentic.',
  ),
  63 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Crown',
    'content' => 'Impeccable production design and nuanced performances across every era.',
  ),
  64 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Crown',
    'content' => 'Claire Foy and Olivia Colman both nailed the role.',
  ),
  65 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Dhurandhar',
    'content' => 'High-octane spy action with slick editing and punchy dialogues.',
  ),
  66 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dhurandhar',
    'content' => 'Keeps the tension high from the opening mission.',
  ),
  67 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Interstellar',
    'content' => 'The docking sequence with Hans Zimmer\'s organ score is pure cinema.',
  ),
  68 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Interstellar',
    'content' => 'A deeply emotional sci-fi masterpiece about time and family.',
  ),
  69 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Jawan',
    'content' => 'Shah Rukh Khan in a dual role brings massive mass-entertainer energy.',
  ),
  70 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Jawan',
    'content' => 'Atlee\'s stylized action and Anirudh\'s BGM keep the momentum flying.',
  ),
  71 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dangal',
    'content' => 'Inspiring true story with phenomenal wrestling choreography.',
  ),
  72 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dangal',
    'content' => 'Aamir Khan\'s physical transformation and emotional depth are remarkable.',
  ),
  73 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dune: Part Two',
    'content' => 'Denis Villeneuve delivered one of the grandest sci-fi epics of the decade.',
  ),
  74 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Dune: Part Two',
    'content' => 'The sandworm riding sequence in IMAX sound is unforgettable.',
  ),
  75 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Parasite',
    'content' => 'Bong Joon-ho blends dark comedy and razor-sharp social thriller effortlessly.',
  ),
  76 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Parasite',
    'content' => 'The basement twist halfway through completely changes the entire film.',
  ),
) as $c) {
                if (isset($userMap[$c['email']], $movieMap[$c['title']])) {
                    Comment::create([
                        'user_id' => $userMap[$c['email']],
                        'movie_id' => $movieMap[$c['title']],
                        'content' => $c['content'],
                    ]);
                }
            }
        }

        if (Watchlist::count() === 0) {
            foreach (array (
  0 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
  ),
  1 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
  ),
  2 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'The Bengal files',
  ),
  3 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Oppenheimer',
  ),
  4 => 
  array (
    'email' => 'admin@moviebox.id',
    'title' => 'Dhurandhar',
  ),
  5 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Inception',
  ),
  6 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Avengers: Doomsday',
  ),
  7 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Avengers: Doomsday',
  ),
  8 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Toy Story 5',
  ),
  9 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Mirzapur Season 4',
  ),
  10 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Panchayat Season 5',
  ),
  11 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Panchayat Season 5',
  ),
  12 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Panchayat Season 5',
  ),
  13 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'Daredevil: Born Again',
  ),
  14 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'Heeramandi Season 1',
  ),
  15 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'The Boys S4',
  ),
  16 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'The Boys S4',
  ),
  17 => 
  array (
    'email' => 'divy@gmail.com',
    'title' => 'Kota Factory',
  ),
  18 => 
  array (
    'email' => 'akshsoni75@gmial.com',
    'title' => 'The Crown',
  ),
  19 => 
  array (
    'email' => 'dev@gmail.com',
    'title' => 'The Crown',
  ),
  20 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
  ),
  21 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
  ),
  22 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
  ),
  23 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Goliyon Ki Raasleela Ram-Leela',
  ),
  24 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Animal',
  ),
  25 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Animal',
  ),
  26 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Animal',
  ),
  27 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Animal',
  ),
  28 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Animal',
  ),
  29 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Oppenheimer',
  ),
  30 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Oppenheimer',
  ),
  31 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Oppenheimer',
  ),
  32 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Oppenheimer',
  ),
  33 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Oppenheimer',
  ),
  34 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Mahavatar Narsimha',
  ),
  35 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Mahavatar Narsimha',
  ),
  36 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Bengal files',
  ),
  37 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Bengal files',
  ),
  38 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Avengers: Doomsday',
  ),
  39 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Avengers: Doomsday',
  ),
  40 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Avengers: Doomsday',
  ),
  41 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Avengers: Doomsday',
  ),
  42 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Toy Story 5',
  ),
  43 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Toy Story 5',
  ),
  44 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Inception',
  ),
  45 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Inception',
  ),
  46 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Inception',
  ),
  47 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Inception',
  ),
  48 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Inception',
  ),
  49 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => '3 Idiots',
  ),
  50 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => '3 Idiots',
  ),
  51 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => '3 Idiots',
  ),
  52 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => '3 Idiots',
  ),
  53 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Dark Knight',
  ),
  54 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'The Dark Knight',
  ),
  55 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'The Dark Knight',
  ),
  56 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'The Dark Knight',
  ),
  57 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Mirzapur Season 4',
  ),
  58 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Mirzapur Season 4',
  ),
  59 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Mirzapur Season 4',
  ),
  60 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Panchayat Season 5',
  ),
  61 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Panchayat Season 5',
  ),
  62 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Panchayat Season 5',
  ),
  63 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Daredevil: Born Again',
  ),
  64 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Daredevil: Born Again',
  ),
  65 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Heeramandi Season 1',
  ),
  66 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Heeramandi Season 1',
  ),
  67 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Stranger Things S5',
  ),
  68 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Stranger Things S5',
  ),
  69 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Stranger Things S5',
  ),
  70 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Stranger Things S5',
  ),
  71 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Sacred Games',
  ),
  72 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Sacred Games',
  ),
  73 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Sacred Games',
  ),
  74 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Breaking Bad',
  ),
  75 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Breaking Bad',
  ),
  76 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Breaking Bad',
  ),
  77 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Breaking Bad',
  ),
  78 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Breaking Bad',
  ),
  79 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'The Boys S4',
  ),
  80 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'The Boys S4',
  ),
  81 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Boys S4',
  ),
  82 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Kota Factory',
  ),
  83 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Kota Factory',
  ),
  84 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'The Crown',
  ),
  85 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Dhurandhar',
  ),
  86 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dhurandhar',
  ),
  87 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Interstellar',
  ),
  88 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Interstellar',
  ),
  89 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Interstellar',
  ),
  90 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Interstellar',
  ),
  91 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Interstellar',
  ),
  92 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Jawan',
  ),
  93 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Jawan',
  ),
  94 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Jawan',
  ),
  95 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Jawan',
  ),
  96 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dangal',
  ),
  97 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dangal',
  ),
  98 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Dangal',
  ),
  99 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Dangal',
  ),
  100 => 
  array (
    'email' => 'priya@moviebox.id',
    'title' => 'Dune: Part Two',
  ),
  101 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Dune: Part Two',
  ),
  102 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Dune: Part Two',
  ),
  103 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Dune: Part Two',
  ),
  104 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Dune: Part Two',
  ),
  105 => 
  array (
    'email' => 'rohan@moviebox.id',
    'title' => 'Parasite',
  ),
  106 => 
  array (
    'email' => 'aarav@moviebox.id',
    'title' => 'Parasite',
  ),
  107 => 
  array (
    'email' => 'kabir@moviebox.id',
    'title' => 'Parasite',
  ),
  108 => 
  array (
    'email' => 'neha@moviebox.id',
    'title' => 'Parasite',
  ),
) as $w) {
                if (isset($userMap[$w['email']], $movieMap[$w['title']])) {
                    Watchlist::firstOrCreate([
                        'user_id' => $userMap[$w['email']],
                        'movie_id' => $movieMap[$w['title']],
                    ]);
                }
            }
        }
    }
}
