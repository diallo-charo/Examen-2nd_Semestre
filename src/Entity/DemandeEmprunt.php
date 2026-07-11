<?php
namespace APP\Entity;

use APP\Repository\LivreRepository;
use APP\Repository\UserRepository;

class DemandeEmprunt{
    private int $id ;
    private string $dateEmprunt;
    private string $dateRetour;
    private string $statu;
    private ?Adherent $user = null;
    #manyToOne
    private ?Livre $livre = null;
    #mapper avec la DB;
    private int $livre_id;
    private int $users_id;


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

    public function getDateEmprunt()
    {
        return $this->dateEmprunt;
    }

    public function setDateEmprunt(string $dateEmprunt)
    {
        $this->dateEmprunt = $dateEmprunt;

        return $this;
    }


    public function getDateRetour()
    {
        return $this->dateRetour;
    }

    public function setDateRetour(string $dateRetour)
    {
        $this->dateRetour = $dateRetour;

        return $this;
    }

    public function getStatu()
    {
        return $this->statu;
    }

    public function setStatu(string $statu)
    {
        return $this->statu = $statu;
    }

    public function getLivre()
    {
        if ($this->livre==null &&  isset($this->livre_id)) {
            $this->livre=LivreRepository::getInstance()->selectById($this->livre_id);
            // var_dump($this->livre);
        }
        return $this->livre;
    }

    public function setLivre(Livre $livre)
    {
        $this->livre = $livre;
        return $this;
    }

    public function getLivre_Id()
    {
        return $this->livre_id;
    }
 
    public function getUsers_Id()
    {
        return $this->users_id;
    }

    public function setUser_Id(int $user_Id)
    {
        $this->users_id = $user_Id;

        return $this;
    }

    public function getUser()
    {
        var_dump($this->users_id);
         $user=UserRepository::getInstance()->selectById($this->users_id);
         var_dump($user);
         return $this->user;

    }

    public function setUser(Adherent $user)
    {
        $this->user = $user;
        return $this;
    }
}