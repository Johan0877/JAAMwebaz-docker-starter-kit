<?php

declare(strict_types=1);

require_once 'flight/Flight.php';

Flight::route('/', function () {
    Flight::render('accueil');
});

Flight::route('/carte', function() {
    Flight::render('carte');
});

Flight::route('/test-db', function () {
    $host = 'db';
    $port = 5432;
    $dbname = 'mydb';
    $user = 'postgres';
    $pass = 'postgres';

    // Connexion BDD
    $link = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");

    $sql = "SELECT * FROM points";
    $query = pg_query($link, $sql);
    $results = pg_fetch_all($query);
    Flight::json($results);
});

Flight::route('GET /api/objets', function () {
    $pdo = new PDO('pgsql:host=db;port=5432;dbname=mydb', 'postgres', 'postgres');
    $rows = $pdo->query("
        SELECT id, nom, ST_Y(geom) AS lat, ST_X(geom) AS lon, min_zoom, depart, type,
        icone_url, icone_largeur, icone_hauteur, icone_ancre_x, icone_ancre_y,
        code, indice, id_objet_requis, id_objet_libere
        FROM objet
        ORDER BY id;
    ")->fetchAll(PDO::FETCH_ASSOC);
    Flight::json($rows);
});

Flight::start();

?>