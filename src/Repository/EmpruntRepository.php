<?php
namespace APP\Repository;

use APP\Config\AbstactReprository;

class EmpruntRepository extends AbstactReprository{
    private function __construct()
    {
        parent::__construct();
        $this->tabName = "DemandeEmprunt";
        $this->className = "APP\\Entity\\DemandeEmprunt";
    }

    private static ?EmpruntRepository $instance = null;

    public static function getInstance():EmpruntRepository{
        if(self::$instance == null){
            self::$instance = new EmpruntRepository();
        }
        return self::$instance;
    }

    // public function selectAllEmprunt(): ?array
    // {
    //     $demandes = parent::selectAll();

    //     foreach ($demandes as $demande) {
    //         $demande->setStatu(
    //             Statu::from($demande->getStatu())
    //         );
    //     }

    //     return $demandes;
    // }


    protected function extraireParametre(object $entite):array{
        $emprunt = $entite;
        return [
            ":dateRetour" => $emprunt->getDateRetour(),
            ":dateEmprunt" => $emprunt->getDateEmprunt(),
            ":statu" => $emprunt->getStatu(),
            ":livre_id" => $emprunt->getLivre_Id(),
            ":user_id" => $emprunt->getUser_Id()
        ];
    }

    protected function contructSql():string{
        return  "INSERT INTO {$this->tabName} (\"dateRetour\",\"dateEmprunt\",\"statu\",\"livre_id\",\"user_id\") values (:dateRetour,:dateEmprunt,:statu,:livre_id,:user_id)";
    }

}