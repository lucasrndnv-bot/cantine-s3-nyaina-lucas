<?php

namespace modeles;

class BaseModele {

    private $pdo;
    public function __construct($db){
        $this->pdo = $db;
    }
    
    public function getAllMenu():?array{
        $sql = 'select code from menus';
        $st = $this->pdo->prepare($sql);
        $st->execute([]);
        return $st->fetchAll();
    }

}