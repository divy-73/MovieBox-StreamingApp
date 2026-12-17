<?php
$movies = [
    1 => 'Maatrubhumi',
    2 => 'Bhoothnath Returns', // Using related because Bhooth Bangla isn't out
    3 => 'The Drama film',
    4 => 'The Super Mario Bros. Movie',
    5 => 'Mardaani 2',
    6 => 'Avengers: Endgame',
    7 => 'Toy Story 4',
    8 => 'Inception',
    9 => '3 Idiots',
    10 => 'The Dark Knight',
    11 => 'Mirzapur (TV series)',
    12 => 'Panchayat (TV series)',
    13 => 'Daredevil (TV series)',
    14 => 'Gullak',
    15 => 'Stranger Things',
    16 => 'Sacred Games (TV series)',
    17 => 'Breaking Bad',
    18 => 'The Boys (TV series)',
    19 => 'Kota Factory',
    20 => 'The Crown (TV series)'
];

foreach ($movies as $id => $title) {
    if ($id <= 5) continue; // Skip the ones we did
    $url = "https://en.wikipedia.org/w/api.php?action=query&titles=" . urlencode($title) . "&prop=pageimages&format=json&pithumbsize=600";
    $json = @file_get_contents($url, false, stream_context_create(['http' => ['header' => 'User-Agent: MovieBoxApp/1.0']]));
    if ($json) {
        $data = json_decode($json, true);
        $pages = $data['query']['pages'] ?? [];
        $page = reset($pages);
        if (!empty($page['thumbnail']['source'])) {
            $imgUrl = $page['thumbnail']['source'];
            file_put_contents(__DIR__ . "/public/posters/movie_{$id}.jpg", file_get_contents($imgUrl));
            echo "Downloaded $title\n";
        } else {
            echo "Not found: $title\n";
        }
    }
}
