<?php
// le fichier qui permet de me connecter à ma BDD
include "conf.php";

// Programmme (requete qui permet de me connecter à ma base de donner)
$bdd= mysqli_connect($serveurBDD,$userBDD,$mdpBDD,$nomBDD);

// si la requete fonctionne afficher Reussi
if($bdd) {
    echo "Connexion reussi";
}
// si elle ne fonctionne pas afficher Erruer
else {
    echo "Erreur de connexion";
}




?>

<html>
    <head>
        <title>
</title>
</head>
<body>
    <!-- Ce qui permet d'une page à l'autre -->
    <form action = "inscription2.php"  method ="POST">
    <!--creer de zone de text pour l'utilisater pour insert ces informations -->
    <label for="nom">nom :</label>
    <input type="text" name="nom" id="nom"> <br>

    <label for="prenom">prenom :</label>
    <input type="text" name="prenom" id="prenom"> <br>
    <label for="login">login :</label>
    <input type="text" name="login" id="login"> <br>
    <label for="mdp">mot de passe</label>
    <input type="text" name="mdp" id="mdp"> <br>

    <!--creer de zone de date pour l'utilisater pour insert ces informations -->
    <label for="date">Date de naissance :</label>
    <input type="date" name="date_of_birth" id="date_of_birth"> <br>

    <!--creer de zone de choix pour l'utilisater pour insert ces informations -->
    <label for = "role"> Rôle :</label>
    <select name="role" id="role">
        <option value="mechant"> Méchant</option>
        <option value="heros"> Héros</option>
    </select><br>

    <input type="submit" value ="Se connecter" > 


    </html>
