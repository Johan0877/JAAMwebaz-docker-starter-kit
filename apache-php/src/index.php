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
        code, indice, id_objet_requis, id_objet_libere, code, indice, enigme, id_objet_requis, id_objet_libere
        FROM escape.objet
        ORDER BY id;
    ")->fetchAll(PDO::FETCH_ASSOC);
    Flight::json($rows);
});

Flight::route('GET /api/scores', function () {
    try {
        $pdo = new PDO('pgsql:host=db;port=5432;dbname=mydb', 'postgres', 'postgres', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $rows = $pdo->query("
            SELECT id, pseudo, temps_secondes AS temps
            FROM escape.scores
            ORDER BY temps_secondes ASC, id ASC
            LIMIT 20
        ")->fetchAll(PDO::FETCH_ASSOC);

        Flight::json($rows);
    } catch (Throwable $e) {
        Flight::json(['error' => $e->getMessage()], 500);
    }
});

Flight::route('POST /api/scores', function () {
    try {
        $pdo = new PDO('pgsql:host=db;port=5432;dbname=mydb', 'postgres', 'postgres', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            $data = Flight::request()->data->getData();
        }

        $pseudo = trim((string)($data['pseudo'] ?? ''));
        $temps = $data['temps'] ?? $data['temps_secondes'] ?? null;

        if ($pseudo === '' || $temps === null || !is_numeric($temps)) {
            Flight::json(['error' => 'Pseudo ou temps invalide'], 400);
            return;
        }

        $stmt = $pdo->prepare("
            INSERT INTO escape.scores (pseudo, temps_secondes)
            VALUES (:pseudo, :temps)
            RETURNING id, pseudo, temps_secondes AS temps
        ");
        $stmt->execute([
            ':pseudo' => mb_substr($pseudo, 0, 50),
            ':temps' => (int)$temps
        ]);

        $created = $stmt->fetch(PDO::FETCH_ASSOC);
        Flight::json($created, 201);
    } catch (Throwable $e) {
        Flight::json(['error' => $e->getMessage()], 500);
    }
});

Flight::start();

?>