<?php

namespace controllers;

use modeles\BaseModele;
use DateTime;

class FormulaireController{
    public function verifier_R1($connexion, $client, $couvert, $menu):int {
        $clientSansEspace = trim($client);
        if($clientSansEspace === "") return 1; // si vide

        // si 'abc' ou contient un ','
        if(!is_numeric($couvert) || str_contains($couvert, ',')) return 2;
        $val = (int) $couvert; 

        if ($val < 1 || $val > 50) return 3;

        // si n'est pas dans la base
        $model = new BaseModele($connexion);
        $codeValide = $model->getAllMenu();
        $found = false;
        for($i = 0; $i < count($codeValide); $i++){
            if ($menu === $codeValide[$i]['code']) $found = true;
        }
        if (!$found) return 4;

        return 0;
    }

    public function verifier_R2($date_debut, $date_fin):int{
        $newDebut = trim($date_debut);
        $newFin = trim($date_fin);
        if(!$this->verifier_R2_unique($newDebut)) return 1;
        if(!$this->verifier_R2_unique($newFin)) return 2;


        // La date de fin n'est pas avant la date de début. Même jour = une réservation d'un jour.
        // Écart en jours entre deux dates (négatif si la seconde est avant la première)
        $a = new DateTime($newDebut);
        $b = new DateTime($newFin);
        $ecart = (int) $a->diff($b)->format('%r%a'); 
        if($ecart < 0) return 3;

        // La durée est d'au plus 5 jours, premier et dernier jour compris.
        $a->modify('+4 day');
        $ecart = (int) $a->diff($b)->format('%r%a'); 
        if($ecart > 0) return 5;

        return 0;    
    }

    private function verifier_R2_unique($date):bool {
        // Les deux dates sont au format AAAA-MM-JJ et existent vraiment (le 2026-02-30 n'existe pas).
        // Vérifier qu'une date existe vraiment
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        $valide = $d !== false && $d->format('Y-m-d') === $date;
        if(!$valide) return false;

        return true;
    }
}