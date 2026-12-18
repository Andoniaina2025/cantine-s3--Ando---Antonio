<?php
declare(strict_types=1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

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
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = trim($donnees['client'] ?? '');        // '' si le champ est absent
    $dateDebut = trim($donnees['date_debut'] ?? ''); // '' si le champ est absent
    $dateFin = trim($donnees['date_fin'] ?? '');     // '' si le champ est absent
    $dateJour = trim($donnees['date_jour'] ?? '');   // ''si le champ est absent


    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';

    $message = null;
    $type = 'erreur';

    // ... contrôles, enregistrement ...


    //R1: champ nom, date couvert
    //--client
    $client = isset($donnees['client']) ? trim($donnees['client']) : '';
    if (mb_strlen($client, 'UTF-8') > 40) {
        $message = $message. " | nombre de caractere doit inferieur 40 |";
    }

    //--couvert par jour
    $couvert_jour = $donnees['couverts'];
    if (filter_var($couvert_jour, FILTER_VALIDATE_INT) !== false) {
        $entier = (int)$couvert_jour;
        if ($entier < 1 || $entier > 50) {
            $message = $message.'| couvert doit entre 1-50|';
        }
    } else {
        $message = $message. " |le couvert jour doit un entier entre 1-50 |";
    }

    //--menu
    $menu = $donnees['menu'];

    $stmt = $pdo->prepare('SELECT * FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $menu_existe = $stmt->fetchColumn();        // false si aucune ligne
  
    if (!$menu_existe) {
        $message = $message." | menu non existe |";
    }
    // R2
    if ($message === null) {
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
    }

    // R3
    if ($message === null) {
        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
        $validJour = $jour !== false && $jour->format('Y-m-d') === $dateJour;

        if (!$validJour) {
            $message = "R3 : la date du jour est invalide.";
        } else {
            // Écart en jours entre deux dates (négatif si la seconde est avant la première)
            $ecart = (int) $jour->diff($debut)->format('%r%a');
            if ($ecart < 2) {
                $message = "R3 : le premier jour doit tomber au moins 2 jours après la date du jour.";
            }
        }
    }

    // R4
    if ($message === null) {
        $jourCourant = clone $debut;

        for ($i = 0; $i < $duree; $i++) {
            $dateTexte = $jourCourant->format('Y-m-d');

            $stmt = $pdo->prepare(
                "SELECT COALESCE(SUM(couverts), 0) FROM reservations
                 WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?"   // Les dates AAAA-MM-JJ se comparent comme du texte
            );
            $stmt->execute([$dateTexte, $dateTexte]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + (int) $couverts > 120) {
                $message = "R4 : plus assez de places le $dateTexte ($dejaReserves couverts déjà réservés sur 120).";
                break;
            }

            $jourCourant->modify('+1 day');   // Passer au jour suivant
        }
    }

    // Enregistrement avec le montant calculé (R5, R6, R7)
    if ($message === null) {
        $montant = calculerMontant((int) $couverts, $duree, $prixCouvert, $ecart);

        $stmt = $pdo->prepare(
            'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$client, $menu, (int) $couverts, $dateDebut, $dateFin, $montant, 'confirmee', $dateJour]);

        $message = "Réservation enregistrée : montant à payer " . ariary($montant) . ".";
        $type = 'succes';
    }




    if ($message) {
        echo $message;
    }

    // erreur ou succes @ date
    if ($message === null) {
        $stmt = $pdo->prepare(
            'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$client, $menu, (int) $couverts, $dateDebut, $dateFin, 0, 'confirmee', $dateJour]);

        $message =  "Réservation enregistrée";
        $type = 'succes';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $donnees,
        'dateJour' => $dateJour,
    ]);

});

function calculerMontant(int $couverts, int $nbJours, int $prixCouvert, int $ecart): int{
    $repas = $couverts * $nbJours;
    $montant = $repas * $prixCouvert;                    

    if ($ecart >= 2 && $ecart <= 4) {                    // R5 : express (+10 %)
        $montant = $montant + intdiv($montant, 10);
    }

    if ($repas >= 100) {                                 // R6 : grand groupe (-10 %)
        $montant = $montant - intdiv($montant, 10);
    }

    return intdiv($montant + 99, 100) * 100;             // R7 : centaine supérieure
}



Flight::start();