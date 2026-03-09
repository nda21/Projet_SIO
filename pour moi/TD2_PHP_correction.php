<?php
//CREATION DE LA CLASSE
class LIVRE
{
    //CREATION DES ATTRIBUTS
    private $ISBN;
    private $Titre;
    private $Prix;
    private $Dispo;

    //CREATION DU CONSTRUCTEUR
    public function __construct( $unISBN,  $unTitre,  $unPrix,  $uneDispo)
    {  
        $this->ISBN=$unISBN;
        $this->Titre=$unTitre;
        $this->Prix=$unPrix;
        $this->Dispo=$uneDispo;
    }
    //CREATION DES GET
    public function getISBN()
    {
        return $this->ISBN;
    }
    public function getTitre()
    {
        return $this->Titre;
    }
    public function getPrix()
    {
        return $this->Prix;
    }
    public function getDispo()
    {
        return $this->Dispo;
    }  
    //CREATION DES SET
    public function set_ISBN($unISBN)
    {  
        $this->ISBN=$unISBN;
    }
    public function set_Titre($unTitre)
    {  
        $this->Titre=$unTitre;
    }
    public function set_Prix($unPrix)
    {  
        $this->Prix=$unPrix;
    }
    public function set_Dispo($uneDispo)
    {  
        $this->Dispo=$uneDispo;
    }
}
//debut Q3
$livre1 = new LIVRE ('EEE032','Programmer en C',10, 1);
$livre2 = new LIVRE ('JAV44','Programmer en java',50, 1);

//debut Q4
$monDico=array();
$monDico["EEE032"]=$livre1;
$monDico[$livre2->getISBN()]=$livre2;

//debut Q5
$monDico["EEE032"]->set_Dispo(0);

//debut Q6
echo "Liste des livres empruntés : <br>";
foreach($monDico as $Lacle=>$unLivre)
{
    if($unLivre->getDispo()==0)
    {
        echo $unLivre->getTitre();
        echo "<br>";
    }
}

//debut Q7

$sommeTab = 0;
$i = 0;

foreach($monDico as $Lacle=>$unLivre)
{
    $i = $i +1;
    $sommeTab = $sommeTab + $unLivre->getPrix();
}

$moyenneTab = $sommeTab / $i;

echo "<hr> moyenne=".$moyenneTab;

//debutQ8
echo "<hr>";
if (isset($monDico["E22"]))
{
    echo "le livre E22 existe";
}
else
{
    echo "le livre E22 n'existe pas";
}


//debutQ9
echo "<hr>";
if (isset($monDico["EEE032"]))
{
    echo "le livre EEE032 existe";
}
else
{
    echo "le livre EEE032 n'existe pas";
}


?>





