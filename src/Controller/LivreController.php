<?php
namespace APP\Controller;

use APP\Config\AbstractController;
use APP\Config\Validator;
use APP\Entity\Livre;
use APP\Service\LivreService;

class LivreController extends AbstractController{

	public function __construct()
    {
        return parent::__construct();
    }

    public function create(): void
    {
        if($_SERVER['REQUEST_METHOD'] == "POST"){
            $isbn = trim($_POST['isbn']);
            $titre = trim($_POST['titre']);
            $auteur = trim($_POST['auteur']);
            $datePub = trim($_POST['datePub']);
            // var_dump($datePub);
            // die();
            $quantiteTotal = trim($_POST['quantiteTotal']);

            Validator::isEmpty($isbn, "isbn" , "Le isbn est obligatoire");
            Validator::isEmpty($titre,"titre","Le titre est Obligatoire");
            Validator::isEmpty($auteur, "auteur", "Le nom de L'auteur est obligatoire");
            Validator::isEmpty($datePub, "datePub","La date de Publication est obligatoire");
            Validator::isEmpty($quantiteTotal,"quantiteTotal","Quantite Obligatoire");

            if(!Validator::validate()){
                $errors = Validator::getErrors();
                $this->render("Livre/create",[
                    "errors" => $errors,
                    "old" => $_POST
                ]);
                exit;
            }
            // erreur metier
            $errors = [];
            $result = LivreService::searchByIsbn($isbn);
            if($result != null){
                $errors ['isbn'] = "Ce Isbn est Deja ";
                if($result->getTitre() == $titre){
                    $errors['titre'] = "Ce titre existe Deja";
                }
            }

            if(count($errors) > 0){
                $this->render("Livre/create",[
                    "errors" => $errors,
                    "old" => $_POST
                ]);
                exit;
            }

            $livre = new Livre();
            $livre->setIsbn($isbn);
            $livre->setTitre($titre);
            $livre->setAuteur($auteur);
            $livre->setDatePub($datePub);
            $livre->setQuantiteTotal((int)$quantiteTotal);
            LivreService::addLivre($livre);
            header("location:/Livre/liste");
            exit;
        }else{
            header("location:/Livre/form");
            exit;
        }

    }


    public function liste(): void
    {
        $livres = LivreService::ListLivre();
        if(isset($livres) && $_SESSION['user']->getRole()->value == "BIBLIOTHECAIRE"){
            $this->render("Livre/liste",[
                "livres" => $livres
            ]);
        }else{
            header("location:/security/login");
        }    
    }


    public function form(): void
    {
        if($_SERVER['REQUEST_METHOD'] == "GET" && $_SESSION['user'] == null  ){
            header("location:/security/login");
            exit;
        }
        $this->render("Livre/create");
    }
}