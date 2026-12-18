<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Regles;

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
    $donnees = Flight::request()->data->getData();

    $client     = (string) ($donnees['client'] ?? '');
    $menu       = (string) ($donnees['menu'] ?? '');
    $couverts   = (string) ($donnees['couverts'] ?? '');
    $date_debut = trim((string) ($donnees['date_debut'] ?? ''));
    $date_fin   = trim((string) ($donnees['date_fin'] ?? ''));
    $date_jour  = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));

    $saisie = [
        'client'     => $client,
        'menu'       => $menu,
        'couverts'   => $couverts,
        'date_debut' => $date_debut,
        'date_fin'   => $date_fin,
    ];

    $message = null;
    $type = 'erreur';

    // R1 : saisies correctes
    if ($message === null) {
        $codesMenus = $pdo->query('SELECT code FROM menus')->fetchAll(PDO::FETCH_COLUMN);
        $message = Regles::verifierSaisies($client, $couverts, $menu, $codesMenus);
    }

    // R2 : dates correctes
    if ($message === null) {
        $message = Regles::verifierDates($date_debut, $date_fin);
    }

    // R3, R4 : à écrire ici, dans cet ordre

    // Aucun refus : enregistrement avec montant 0 (le prix arrive au niveau 2)
    if ($message === null) {
        $stmt = $pdo->prepare(
            'INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, 0, \'confirmee\', :date_reservation)'
        );
        $stmt->execute([
            ':client'           => trim($client),
            ':menu'             => $menu,
            ':couverts'         => (int) $couverts,
            ':date_debut'       => $date_debut,
            ':date_fin'         => $date_fin,
            ':date_reservation' => $date_jour,
        ]);

        $message = 'Réservation enregistrée.';
        $type = 'succes';
        $saisie = [];
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $date_jour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();