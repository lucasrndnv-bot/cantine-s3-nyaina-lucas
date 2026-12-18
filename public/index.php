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
    $pdo = Database::connexion();

    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent
    $menu = $donnees['menu'];
    $couvertsParJour = $donnees['couverts'] ?? 0;
    $premierJour = $donnees['date_debut'] ?? '';
    $dernierJour = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'];
    $satutDefaut = 'confirmee';
    $montantDefaut = 0;

    // client, menu, couverts (par jour), date_debut, date_fin, montant, statut (confirmee ou annulee), date_reservation
    $sql = 'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, date_reservation, montant, statut) values (:client, :menu, :couverts, :date_debut, :date_fin, :date_reservation, :montant, :statut)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':client' => $client, ':menu' => $menu, ':couverts' => $couvertsParJour,
        ':date_debut' => $premierJour, ':date_fin' => $dernierJour, ':date_reservation' => $dateJour,
        ':montant' => $montantDefaut, ':statut' => $satutDefaut
    ]);

    $resultat = 'Reservation enregistree';

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
