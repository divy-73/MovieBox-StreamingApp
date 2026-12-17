<?php

$movies = [
    // wiki title => DB title (desired file name)
    'Maatrubhumi' => 'Maatrubhumi',
    'Bhoothnath Returns' => 'Bhooth Bangla',
    'The Drama film' => 'The Drama',
    'The Super Mario Bros. Movie' => 'Super Mario Galaxy Movie',
    'Mardaani 2' => 'Mardaani 3',
    'Avengers: Endgame' => 'Avengers: Doomsday',
    'Toy Story 4' => 'Toy Story 5',
    'Inception' => 'Inception',
    '3 Idiots' => '3 Idiots',
    'The Dark Knight' => 'The Dark Knight',
    'Mirzapur (TV series)' => 'Mirzapur Season 4',
    'Panchayat (TV series)' => 'Panchayat Season 5',
    'Daredevil (TV series)' => 'Daredevil: Born Again',
    'Gullak' => 'Gullak Season 5',
    'Stranger Things' => 'Stranger Things S5',
    'Sacred Games (TV series)' => 'Sacred Games',
    'Breaking Bad' => 'Breaking Bad',
    'The Boys (TV series)' => 'The Boys S4',
    'Kota Factory' => 'Kota Factory',
    'The Crown (TV series)' => 'The Crown'
];

$context = stream_context_create(['http' => ['header' => "User-Agent: MovieBoxApp/1.0\r\n"]]);

foreach ($movies as $wiki_title => $db_title) {
    $url = "https://en.wikipedia.org/w/api.php?action=query&titles=" . urlencode($wiki_title) . "&prop=pageimages&format=json&pithumbsize=600";
    $json = @file_get_contents($url, false, $context);
    
    if ($json) {
        $data = json_decode($json, true);
        $pages = $data['query']['pages'] ?? [];
        $page = reset($pages);
        
        if (!empty($page['thumbnail']['source'])) {
            $imgUrl = $page['thumbnail']['source'];
            // Sanitize title for filename
            $safeTitle = preg_replace('/[^A-Za-z0-9_\-\s:]/', '', $db_title);
            $safeTitle = str_replace(':', ' -', $safeTitle);
            $ext = pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
            if (!$ext) $ext = 'jpg';
            $filename = trim($safeTitle) . '.' . $ext;
            
            $imgData = @file_get_contents($imgUrl, false, $context);
            if ($imgData !== false) {
                file_put_contents(__DIR__ . "/public/posters/" . $filename, $imgData);
                echo "Downloaded: " . $filename . "\n";
            } else {
                echo "Failed to download image from $imgUrl for $db_title (Trying cURL)\n";
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $imgUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_USERAGENT, 'MovieBoxApp/1.0');
                $output = curl_exec($ch);
                if ($output) {
                     file_put_contents(__DIR__ . "/public/posters/" . $filename, $output);
                     echo "Downloaded via cURL: " . $filename . "\n";
                }
                curl_close($ch);
            }
        } else {
            echo "No image found for: " . $wiki_title . "\n";
        }
    } else {
        echo "Failed to fetch JSON for $wiki_title\n";
    }
}
