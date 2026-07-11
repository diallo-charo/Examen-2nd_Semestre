<?php
namespace APP\Repository;

use APP\Config\AbstactReprository;
use APP\Entity\Livre;


class LivreRepository extends AbstactReprository{
    private static ?LivreRepository $instance = null; 

    private function __construct()
    {
        parent::__construct();
        $this->tabName = "Livre";
        $this->className = "APP\\Entity\\Livre";
    }

    public static function getInstance():LivreRepository{
        if(self::$instance == null){
            self::$instance = new LivreRepository();
        }
        return self::$instance;
    }

    protected function extraireParametre(object $entite):array{
        $livre = $entite;
        return [
            ":isbn" => $livre->getIsbn(),
            ":titre" => $livre->getTitre(),
            ":quantiteTotal" => $livre->getQuantiteTotal(),
            ":quantiteEmprunt" => 0,
            ":auteur" => $livre->getAuteur(),
            ":datePub" => $livre->getDatePub()
        ];
    }

    protected function contructSql():string{
        return  "INSERT INTO {$this->tabName} (\"isbn\",\"titre\",\"quantiteTotal\",\"quantiteEmprunt\",\"auteur\",\"datePub\") values (:isbn,:titre,:quantiteTotal,:quantiteEmprunt,:auteur,:datePub)";
    }

    // public function insert(Livre $livre):int{
    //     $isbn = $livre->getIsbn();
    //     $titre = $livre->getTitre();
    //     $quantiteTotal = $livre->getQuantiteTotal();
    //     $quantiteEmprunt = 0;
    //     $auteur = $livre->getAuteur();
    //     $anneePub = $livre->getDatePub();
    //     $sql = "INSERT INTO {$this->tabName} (isbn,titre,quantiteTotal,quantiteEmprunt,auteur,anneePub) values (:isbn,:titre,:quantiteTotal,:quantiteEmprunt,:auteur,:anneePub)";
    //     $pdo = $this->getConnection();
    //     $cursor = $pdo->prepare($sql);
    //     $cursor->execute([
    //         ":isbn" => $isbn,
    //         ":titre" => $titre,
    //         ":quantiteEmprunt" => $quantiteEmprunt,
    //         ":quantiteTotal" => $quantiteTotal,
    //         ":auteur" => $auteur,
    //         ":anneePub" => $anneePub
    //     ]);
    //     $this->closeConnection();    
    //     return $cursor->rowCount();
    // }

    public  function selectByIsbn(string $isbn):?Livre{
        $result = $this->selectBy("isbn",$isbn);
        return $result;
    }

    public function selectById(int $id):?Livre{
        $result = $this->selectBy("id",$id);
        return $result;
    }

    


    
}