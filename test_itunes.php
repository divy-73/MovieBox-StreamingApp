<?php
$movies = [
    'Maatrubhumi',
    'Bhoothnath Returns',
    'The Drama',
    'Super Mario Bros',
    'Mardaani 2',
    'Avengers Endgame',
    'Toy Story 4',
    'Inception',
    '3 Idiots',
    'The Dark Knight',
    'Mirzapur',
    'Panchayat',
    'Daredevil',
    'Gullak',
    'Stranger Things',
    'Sacred Games',
    'Breaking Bad',
    'The Boys',
    'Kota Factory',
    'The Crown'
];

foreach ($movies as $title) {
    if (in_array($title, ['Mirzapur', 'Panchayat', 'Daredevil', 'Gullak', 'Stranger Things', 'Sacred Games', 'Breaking Bad', 'The Boys', 'Kota Factory', 'The Crown'])) {
        $entity = 'tvSeason';
    } else {
        $entity = 'movie';
    }
    
    $url = "https://itunes.apple.com/search?term=" . urlencode($title) . "&entity=" . $entity . "&limit=1";
    $json = file_get_contents($url);
    if ($json) {
        $data = json_decode($json, true);
        if (!empty($data['results'])) {
            $artwork = $data['results'][0]['artworkUrl100'];
            $artworkLarge = str_replace('100x100bb', '600x600bb', $artwork);
            echo "Found $title: $artworkLarge\n";
        } else {
            echo "Not found: $title\n";
        }
    }
}
