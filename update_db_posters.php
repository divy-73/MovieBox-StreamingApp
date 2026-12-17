<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Movie;

$movies = Movie::all();
foreach ($movies as $movie) {
    $safeTitle = preg_replace('/[^A-Za-z0-9_\-\s:]/', '', $movie->title);
    $safeTitle = str_replace(':', ' -', $safeTitle);
    
    // We already downloaded some as .png and some as .jpg
    $filenameJPG = trim($safeTitle) . '.jpg';
    $filenamePNG = trim($safeTitle) . '.png';
    
    if (file_exists(public_path('posters/' . $filenamePNG))) {
        $movie->poster_url = '/posters/' . $filenamePNG;
    } else {
        $movie->poster_url = '/posters/' . $filenameJPG;
    }
    
    $movie->save();
    echo "Updated {$movie->title} to use {$movie->poster_url}\n";
}
