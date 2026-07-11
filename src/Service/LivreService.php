<?php
namespace APP\Service;

use APP\Entity\Livre;
use APP\Repository\LivreRepository;

final class LivreService{
    private function __construct()
    {
       
    }

    public static function addLivre(Livre $liv):int{
        $livre = LivreRepository::getInstance();
        return $livre->insert($liv);
    }

    public static function ListLivre():?array{
        $livre = LivreRepository::getInstance();
        return $livre->selectAll();
    }

    public static function searchByIsbn(string $isbn):?Livre{
        $livre = LivreRepository::getInstance();
        return $livre->selectByIsbn($isbn);
    }
}