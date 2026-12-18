<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent
    $dateDebut = trim($donnees['date_debut'] ?? '');
    $dateFin   = trim($donnees['date_fin'] ?? '');
    $dateJour  = trim($donnees['date_jour'] ?? '');

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();



<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client   = trim($donnees['client'] ?? '');
    $menu     = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';       // '' si le champ est absent
    $dateFin = $donnees['date_fin'] ?? '';           // '' si le champ est absent
    $dateJour = $donnees['date_jour'] ?? '';         // '' si le champ est absent


    $message = null;
    $type = 'erreur';

    //R1 (votre code)
    // R2 : dates correctes
    // Vérifier qu'une date existe vraiment
    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $validDebut = $debut !== false && $debut->format('Y-m-d') === $dateDebut;   // 2026-02-30 : faux

    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);
    $validFin = $fin !== false && $fin->format('Y-m-d') === $dateFin;

    if (!$validDebut || !$validFin) {
        $message = "R2 : les dates doivent être au format AAAA-MM-JJ et exister.";
    } elseif ($dateFin < $dateDebut) {
        // Les dates AAAA-MM-JJ se comparent comme du texte
        $message = "R2 : la date de fin ne peut pas être avant la date de début.";
    } else {
        // Écart en jours entre deux dates (négatif si la seconde est avant la première)
        $duree = (int) $debut->diff($fin)->format('%r%a') + 1;   // premier et dernier jour compris
        if ($duree > 5) {
            $message = "R2 : la réservation ne peut pas dépasser 5 jours.";
        }
    }
});

