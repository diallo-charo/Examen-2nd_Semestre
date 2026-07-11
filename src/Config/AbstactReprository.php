<?php
namespace APP\Config;

use APP\Entity\Adherent;
use APP\Entity\Bibliothecaire;
use APP\Entity\Role;
use Exception;

abstract class AbstactReprository{
    private ?\PDO $pdo = null;
    protected string $tabName;
    protected string $className;

    protected function __construct()
    {
        
    }

    public function getConnection():\PDO{
        try{
            $this->pdo = new \PDO(
                "pgsql:host=localhost;port=5432;dbname=gestion_bibliotech",
                "postgres",
                "Lilcharo2003"
            );
        }catch(Exception $e){
            echo $e->getMessage()."\n";
            echo "Erreur de connection a la DB\n";
        }
        return $this->pdo;
    }

    public function closeConnection():void{
        $this->pdo = null;
    }

    public function selectAll():?array{
        $pdo = $this->getConnection();
        $sql = "SELECT * FROM {$this->tabName}";
        $cursor = $pdo->query($sql);
        $data = $cursor->fetchAll(\PDO::FETCH_CLASS , $this->className);
        $this->closeConnection();
        return $data;
    }


    final public function insert(object $entite):int{
        $param = $this->extraireParametre($entite);
        $sql = $this->contructSql();
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare($sql);
        $cursor->execute($param);
        $this->closeConnection();    
        return $cursor->rowCount();
    }

    public function selectBy(string $colonne, mixed $value):?object{
        $pdo = $this->getConnection();
        $sql = "SELECT * FROM {$this->tabName} where {$colonne} = :value";
        $cursor = $pdo->prepare($sql);
        $cursor->execute([":value" => $value]);
        $data = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $data?:null;
    }

    public function selectAllBy(string $colonne, mixed $value): ?array
{
    $pdo = $this->getConnection();
    $sql = "SELECT * FROM {$this->tabName} WHERE {$colonne} = :value";
    $cursor = $pdo->prepare($sql);
    $cursor->execute([":value" => $value]);
    $cursor->setFetchMode(\PDO::FETCH_ASSOC);
    $lignes = $cursor->fetchAll();
    $this->closeConnection();

    if (!$lignes) return null;

    $resultats = [];
    foreach ($lignes as $ligne) {
        $roleEnum = Role::from($ligne['role']);
        $user = ($roleEnum === Role::BIBLIOTHECAIRE) 
            ? new Bibliothecaire() 
            : new Adherent();

        $user->setNom($ligne['nom']);
        $user->setPrenom($ligne['prenom']);
        $user->setDateNaissance($ligne['dateNaissance']);
        $user->setLogin($ligne['login']);
        $user->setPassword($ligne['passWord']);
        $user->setRole($roleEnum);

        if ($user instanceof Adherent && !empty($ligne['dateNaissance'])) {
            $user->setDateNaissance($ligne['dateNaissance']);
        }

        $resultats[] = $user;
    }
    return $resultats;
}


    abstract protected function contructSql():string;
    abstract protected function extraireParametre(object $entite):array;

}