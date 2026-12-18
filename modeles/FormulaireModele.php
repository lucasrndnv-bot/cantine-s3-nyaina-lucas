<?php

namespace modeles;

class FormulaireModele {

    private $pdo;
    public function __construct($db){
        $this->pdo = $db;
    }

    public function insertReservation($client, $menu, $couvertsParJour, $premierJour, $dernierJour, $dateJour, $montant, $satut){

    // client, menu, couverts (par jour), date_debut, date_fin, montant, statut (confirmee ou annulee), date_reservation
        $sql = 'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, date_reservation, montant, statut) values (:client, :menu, :couverts, :date_debut, :date_fin, :date_reservation, :montant, :statut)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':client' => $client, ':menu' => $menu, ':couverts' => $couvertsParJour,
            ':date_debut' => $premierJour, ':date_fin' => $dernierJour, ':date_reservation' => $dateJour,
            ':montant' => $montant, ':statut' => $satut
        ]);
    }
}