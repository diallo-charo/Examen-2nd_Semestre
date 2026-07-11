<?php
namespace APP\Entity;

use APP\Entity\Role;

abstract class Users{
    protected string $login;
    protected string $passWord;
    protected string $nom;
    protected string $prenom;
    protected Role $role;

    protected ?array $demandeEmprunt;

    protected function __construct()
    {
        
    }

    public function getLogin():string{
        return $this->login;
    }

    public function setLogin(string $login){
        $this->login = $login;
    }

    public function getPassWord():string{
        return $this->passWord;
    }

    public function setPassWord(string $passWord):void{
        $this->passWord = $passWord;
    }

    public function getRole()
    {
        return $this->role;
    }

    public function setRole(Role $role)
    {
        $this->role = $role;

        return $this;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom(string $nom)
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom)
    {
        $this->prenom = $prenom;

        return $this;
    }
}