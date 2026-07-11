<?php
namespace APP\Repository;

use APP\Config\AbstactReprository;
use APP\Entity\Adherent;
use APP\Entity\Bibliothecaire;
use APP\Entity\Role;
use APP\Entity\Users;

class UserRepository extends AbstactReprository{
    private static ?UserRepository $instance= null;

    public static function getInstance():UserRepository{
        if(self::$instance == null){
            self::$instance = new UserRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tabName = "Users";
        $this->className = "APP\\Entity\\Users";
    }

    protected function contructSql():string{
        return "INSERT INTO {$this->tabName} (nom,prenom,\"dateNaissance\",login,\"passWord\",role) 
        values (:nom,:prenom,:dateNaissance,:login,:passWord,:role)";
    }

    protected function extraireParametre(object $entite):array{
        if(!$entite instanceof Adherent){
            throw new \InvalidArgumentException("Entité Adherent attendue");
        }
        return [
            // ":matricule" => $entite->getMatricule(),
            ":nom" => $entite->getNom(),
            ":prenom" => $entite->getPrenom(),
            ":dateNaissance" => $entite->getDateNaissance(),
            ":login" => $entite->getLogin(),
            ":passWord" => $entite->getPassWord(),
            ":role" => "ADHERENT"
        ];
    }

    public function selectByLogin(string $login):?Users{
        $result = $this->selectBy("login",$login);
        return $result;
    }

    


  public function selectUserByEmail(string $email): ?Users
    {
        $pdo = $this->getConnection();
        $sql = "SELECT * FROM {$this->tabName} WHERE login = :email";
        $cursor = $pdo->prepare($sql);
        $cursor->execute([":email" => $email]);
        $cursor->setFetchMode(\PDO::FETCH_ASSOC);
        $row = $cursor->fetch();

        $this->closeConnection();

        if (!$row) {
            return null;
        }

        // Conversion de la valeur SQL en cas d'enum
        $roleEnum = Role::from($row['role']);

        // Choix de la bonne classe selon le rôle
        $user = ($roleEnum === Role::BIBLIOTHECAIRE) ? new Bibliothecaire() : new Adherent();

        // Hydratation de l'objet
        $user->setNom($row['nom']);
        $user->setLogin($row['login']);
        $user->setPassWord($row['passWord']);
        $user->setRole($roleEnum);
        return $user;
    }

    public function selectAllAdherents(): ?array
    {
        $data = $this->selectAllBy("role", "ADHERENT");
        $this->closeConnection();
        return $data;
    }

    public function selectById(mixed $value):?array{
        $user = $this->selectAllBy("id","$value");
        $this->closeConnection();
        return $user;
    }


}

    

    // public function selectUserByEmail(string $email):?Users{

    //     $pdo = $this->getConnection();
    //     $sql = "SELECT * FROM {$this->tabName} where login = :email";
    //     $cursor = $pdo->prepare($sql);
    //     $cursor->execute([":email" => $email]);
    //     $data = $cursor->fetchObject($this->className);
    //     $this->closeConnection();
    //     return $data;
    // }