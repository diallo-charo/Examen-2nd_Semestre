<?php
namespace APP\Controller;

use APP\Config\AbstractController;
use APP\Service\EmpruntService;

class EmpruntController extends AbstractController{
    public function __construct()
    {
        parent::__construct();
    }

    public function liste():void{
        $emprunts = EmpruntService::ListEmprunt();
        $this->render("Emprunt/liste", ["emprunts" => $emprunts]);
    }

    public function create():void{
        // Implementation for creating an emprunt
    }

    public function form():void{
        // Implementation for displaying the form to create an emprunt
    }
}