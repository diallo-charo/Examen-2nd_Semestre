<?php
namespace APP\Service;

use APP\Entity\DemandeEmprunt;
use APP\Repository\EmpruntRepository;

class EmpruntService{
    private function __construct()
    {
       
    }

    public static function addEmprunt(DemandeEmprunt $demande):int{
        $emprunt = EmpruntRepository::getInstance();
        return $emprunt->insert($demande);
    }

    public static function ListEmprunt():?array{
        $emprunt = EmpruntRepository::getInstance();
        return $emprunt->selectAll();
    }
}