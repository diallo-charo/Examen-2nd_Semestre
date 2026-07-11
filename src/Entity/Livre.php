<?php
namespace APP\Entity;


class Livre{
    private int $id;
    private string $isbn;
    private string $titre;
    private string $auteur;
    private string $datePub;
    private int $quantiteTotal;
    private int $quantiteEmprunt;

    private ?array $demandes;

    public function __construct()
    {
        
    }
    public function getId()
    {
        return $this->id;
    }

    public function setId(int $id)
    {
        $this->id = $id;

        return $this;
    }

    public function getIsbn()
    {
        return $this->isbn;
    }

    public function setIsbn(string $isbn)
    {
        $this->isbn = $isbn;

        return $this;
    }

    public function getTitre()
    {
        return $this->titre;
    }
 
    public function setTitre(string $titre)
    {
        $this->titre = $titre;

        return $this;
    }

    public function getAuteur()
    {
        return $this->auteur;
    }

    public function setAuteur(string $auteur)
    {
        $this->auteur = $auteur;

        return $this;
    }

    public function getDatePub():string
    {
        return $this->datePub;
    }

    public function setDatePub(string $datePub)
    {
        $this->datePub = $datePub;

        return $this;
    }

    public function getQuantiteTotal()
    {
        return $this->quantiteTotal;
    }

    public function setQuantiteTotal(int $quantiteTotal)
    {
        $this->quantiteTotal = $quantiteTotal;

        return $this;
    }

    public function getQuantiteEmprunt()
    {
        return $this->quantiteEmprunt;
    }

    public function setQuantiteEmprunt(int $quantiteEmprunt)
    {
        $this->quantiteEmprunt = $quantiteEmprunt;

        return $this;
    }

    public function quantiteDisponible():int{
        return $this->quantiteTotal - $this->quantiteEmprunt;
    }

    public function affectDemandeLivre(DemandeEmprunt $demande){
        $this->demandes [] = $demande;
    }

    public function getAllDemandeLivre():?array{
        return [];
    }
}