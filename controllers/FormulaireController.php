<?php

namespace controllers;

use modeles\BaseModele;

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
}