<?php
namespace controllers;

use PDO ;
use DateTime;

class Control_Delai_Dispo{
    

const DELAI_MIN = 2;
const NB_PERSO_MAX = 120;   

public static function VDelai(string $d_debut, string $d_jour): ?string
{
    $ecart = (int) (new DateTime($d_jour))->diff(new DateTime($d_debut))->format('%r%a');

    if ($ecart < self::DELAI_MIN) {
        return 'R3 : le premier jour doit tomber au moins 2 jours après la date du jour.';
    }

    return null;
}

        public static function VDisponibilite(PDO $pdo ,String $d_debut ,String $d_fin , int $nb_couvert ) : ?String 
        {
            $jour = new DateTime($d_debut);
            $fin = new DateTime($d_fin);
            $stmt=$pdo->prepare("Select sum(couverts) from reservations where statut='confirmee' and date_debut<= :jour and date_fin>= :jour");

            while($jour<=$fin){
                $j=$jour->format('Y-m-d');
                $stmt->execute([':jour'=>$j]);
                $deja = (int) $stmt->fetchColumn();

                if($deja+$nb_couvert> self:: NB_PERSO_MAX ){
                    return 'R4 : le nombre de places 120 par jour est depassee w ';
                }

                $jour->modify('+1 day');
            }
            return null;
        }
}
?>