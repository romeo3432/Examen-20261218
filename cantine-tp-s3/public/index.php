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
    $client     = $_POST['client'];
    $menu       = $_POST['menu'];
    $couverts   = $_POST['couverts'];
    $date_debut = $_POST['date_debut'];
    $date_fin   = $_POST['date_fin'];
    $date_jour  = $_POST['date_jour'];

    
    $pdo = Database::connexion();
/*
    'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin,
             montant, statut, date_reservation, date_annulation, remboursement)
            VALUES (?, ?, ?, ?, ?, 0, ?, ?, NULL, NULL)'
*/
    $stmt = $pdo->prepare('INSERT INTO reservations 
    (client, menu, couverts, date_debut, date_fin,montant, statut, date_reservation, date_annulation, remboursement) VALUES 
    (:client,:menu,:couverts,:date_debut,:date_fin,:date_fin,:statut,:date_reservation,:date_annulation,:remboursement)');
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $date_debut,
        ':date_fin' => $date_fin,
        ':statut' => 0,
        ':date_reservation' => 2026-15-15,
        ':date_annulation' => 2026-15-15,
        ':remboursement' => 0
        ]);

/*
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $prix = $stmt->fetchColumn();        // false si aucune ligne

    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
*/


    echo  $client," | ", $menu, " | ", $couverts, " | ", $date_debut, " | ", $date_fin, " | ", $date_jour;
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
