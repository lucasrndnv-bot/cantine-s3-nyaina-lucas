<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use controllers\FormulaireController;
use modeles\FormulaireModele;
use controllers\Control_Delai_Dispo;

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

    $type = 'succes';

    try{

        
        $controller = new FormulaireController();
        $model = new FormulaireModele($pdo);
        $codeRetour = $controller->verifier_R1($pdo, $client, $couvertsParJour, $menu);
        if($codeRetour !== 0){
            $resultat = 'Valeur de champ invalide R1: '.$codeRetour;
        }
        else {
            $codeRetour = $controller->verifier_R2($premierJour, $dernierJour);
            if($codeRetour !== 0){
                $resultat = 'Valeur de champ invalide R2: '.$codeRetour;
            }
            else{
                $erreur = Control_Delai_Dispo::VDelai($premierJour, $dateJour)?? Control_Delai_Dispo::VDisponibilite($pdo, $premierJour, $dernierJour, (int) $couvertsParJour);
                if ($erreur !== null) {
                    throw new \Exception($erreur);
                }
                else{
                    $model->insertReservation($client, $menu, $couvertsParJour, $premierJour, $dernierJour, $dateJour, $montantDefaut, $satutDefaut);
                    $resultat = 'Reservation enregistree';
                }

            }
        }
    } catch (\Throwable $th){
        $resultat = $th->getMessage();
        $type = 'erreur';
    }

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat,        // texte affiché en haut de page
        'type' => $type,       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
