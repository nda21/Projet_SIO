<?php
class Livre
{
    private $ISBN ; // membre privé
    private  $Titre ;
    private $Prix ;
    private booleen $Dispo ;

    public function _construct($unisbn, $untitre, $unprix, $undispo) //constructeur public
    {
        $ISBN = $iunsbn;
        $Titre = $untitre;
        $Prix = $unprix;
        $Dispo = $undispo;

    }
    public function getISBN()
    {
        return $ISBN ;
    }
    public function ISBN()
    {
        $ISBN = $unisbn ;
    }
    
    public function getTitre()
    {
        return $Titre ;
    }
    public function Titre()
    {
        $Titre = $untitre ;
    }
    public function getPrix()
    {
        return $Prix ;
    }
    public function Prix()
    {
        $Prix = $unprix ;
    }

    public function getDispo()
    {
        return $Dispo ;
    }
    public function Dispo()
    {
        $Dispo = $undispo ;
    }


}

$Livre1 = new Livre ("EEE032","programmer en C",10,1);
$Livre2 = new Livre ("JAV44","programmer en java",50,1);

//Q4
$monDico = array();
$monDico["EEE032"] = $Livre1 ;


?>
