<?php
namespace APP\Entity;

use APP\Entity\Users;


class Adherent extends Users{
    // private string $matricule;
    private string $dateNaissance;


    public function __construct()
    {
        return parent::__construct();
    }


    public function getDateNaissance()
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(string $dateNaissance)
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }
}