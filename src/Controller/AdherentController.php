<?php
namespace APP\Controller;

use APP\Config\AbstractController;
use APP\Service\UserService;

class AdherentController extends AbstractController{
    public function __construct()
    {
        parent::__construct();
    }

    public function liste():void{
        $adherents = UserService::ListAllAdherent();
        $this->render("Adherent/liste", 
            ["adherents" => $adherents]  );
    }

    public function create():void{
       
    }

    public function form():void{

    }
}