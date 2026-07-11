<?php
namespace APP\Controller;

use APP\Config\Validator;
use APP\Entity\Adherent;
use APP\Service\UserService;

class securityController{
    
    public function __construct()
    {
       
    }

    public function login(){
        if ($_SERVER['REQUEST_METHOD'] == "GET")
            require_once dirname(__DIR__)."/View/security/login.php";
        elseif ($_SERVER['REQUEST_METHOD'] == "POST") {
            $login = trim($_POST['login']);
            $password = trim($_POST['passWord']);

            Validator::isEmpty($login,"login","login est obligatoire");
            Validator::isEmpty($password,"passWord","Mot de pass obligatoire");

            if(!Validator::validate()){
                $errors = Validator::getErrors();
                require_once dirname(__DIR__)."/View/security/login.php";
                exit;
            }

            $user = UserService::getUserByEmail($login);
            $errors = [];
            if ($user == null || $user->getPassWord() != $password){
                $errors['connexion'] = "Login ou mot de pass incorrect";
                require_once dirname(__DIR__)."/View/security/login.php";
                exit;
            }

            $_SESSION['user'] = $user;
            if (isset($user) && $user->getRole()->value == 'BIBLIOTHECAIRE'){
                header("location:/Livre/liste");
            }elseif(isset($user) && $user->getRole()->value == 'ADHERENT'){
                echo "je suis un adherent Implementer la page d'acceuil de l'adherent";
                // header("location:/Livre/liste"); // je dois mettre la page d'acceuil de l'adherent
            }else{
                $errors['connexion']="Pas l'autorisation de vous connection ";
                require_once dirname(__DIR__)."/View/security/login.php";
                exit;
            }
        }
        exit;
    }

    public function logOut():void{
        unset($_SESSION['user']);
        session_destroy();
        header("location:/security/login"); 
        exit; 
    }

    public function inscription(): void
    {
        require_once dirname(__DIR__)."/View/security/inscription.php";
    }

    public function create():void{
        if($_SERVER['REQUEST_METHOD'] == "POST"){
            extract($_POST);
            //nom,prenom,login,password,dateNaissance

            Validator::isEmpty($nom,"nom","le nom est obligatoire");
            Validator::isEmpty($prenom,"prenom","Le prenom est obligatoire");
            Validator::isEmpty($login,"login","le Login est obligatoire");
            Validator::isEmpty($passWord,"passWord","le mot de passe est obligatoire");
            Validator::isEmpty($dateNaissance,"dateNaissance","la date de naissance est obligatoire");

            if(!Validator::validate()){
                $errors = Validator::getErrors();
                require_once dirname(__DIR__)."/View/security/inscription.php";
                exit;
            }

            $user = UserService::getUserByEmail($login);
            $errors = [];
            if($user != null){
                $errors ['login'] = 'Ce login est deja utiliser';
                require_once dirname(__DIR__)."/View/security/inscription.php";
                exit;
            }
            var_dump($nom,$prenom,$login,$passWord,$dateNaissance);
            $user = new Adherent();
            $user->setNom($nom);
            $user->setPrenom($prenom);
            $user->setLogin($login);
            $user->setPassWord($passWord);
            $user->setDateNaissance($dateNaissance);
            UserService::inscription($user);  
            header("location:/security/login");
            exit;
        }else{
            header("location:/security/inscription");
            exit;
        }
    }
    
}