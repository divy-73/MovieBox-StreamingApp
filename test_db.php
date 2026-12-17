<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=laravel', 'root', '');
$rows = $pdo->query('SELECT id, title, poster_url FROM movies LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
