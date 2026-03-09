<?php

class LIVRE 
{
    private $ISBN;
    private $Titre;
    private $Prix;
    private $Dispo;
    
public function __construct($lISBN, $leTitre, $lePrix, $leDispo)
{
    $this -> ISBN = $lISBN;
    $this -> Titre = $leTitre;
    $this -> Prix = $lePrix;
    $this -> Dispo = $leDispo;

}

public function getlISBN()
{
    return $this -> ISBN ;
}
public function setlISBN( $lISBN)
{
    $this.$ISBN = $lISBN;
}
public function getleTitre()
{
    return $this -> Titre;
}
public function setleTitre( $leTitre)
{
    $this.$Titre = $leTitre;
}
public function getlePrix()
{
    return $this -> Prix ;
}
public function setlePrix( $lePrix)
{
    $this.$Prix = $lePrix;
}
public function getleDispo()
{
    return $this -> Dispo ;
}
public function setleDispo( $leDispo)
{
    $this.$Dispo = $leDispo;
}



}

$L1 = new LIVRE ('EEE032','programme en C',10, true);

$L2 = new LIVRE('JAV44','programme en java',50, true);

echo "Livre 1 : "+ $L1 ;

// Q4 
$monDisco =array();
$monDisco['EEE032']

?>