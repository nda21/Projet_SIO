<?php
session_start();
// le fichier qui permet de me connecter à ma BDD
include "conf.php";

if (isset ($_POST['send_deco'])){
     echo " Vous êtes deconnecter <br>";
     session_destroy();
}
if ($bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD))

     {//si la connexion a réussi 
        echo "connexion BDD réussie !";
}
else //mais si elle rate.. 

{
    // Si la connexion échoue, affiche un message d'erreur
    echo 'Erreur';// On affiche une message d'erreur. 
}
//à partir de <Doctype html> c'est ap1.2


?>


<html>
    <head>
        <title> </title>
    <body>
        <form action = "accueil.php" method = "POST">
        <label for="login"> login : </label>
        <input type = "text" name = "login"  id = "login"  required> 
<br>
        <label for="mdp"> Mot de passe : </label>
        <input type = "text" name = "mdp"  id = "mdp"  required> <br><br>
        <a href = "Inscription.php"> Inscrivez-vous <br><br>
        <input type ="submit" value ="Se connecter" name ="sen_cond">
        

        </html>