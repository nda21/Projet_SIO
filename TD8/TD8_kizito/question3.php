<?php

session_start();
include "conf.php";
//si on a cliqué sur le bouton connexion
if (isset($_POST["btn_connexion"])) 
{
	$couple = $_POST['couple']; 
	$pleurer = $_POST['pleurer']; 
	$trompé = $_POST['trompé'];
	$manipule =$_POST['manipule'];
    $goumin =$_POST['goumin'];
}

        echo " bonjour Monsieur/Madame ".$_SESSION['nom'];
	
	// on se connecte à MySQL 
	if($connexion = mysqli_connect($serveur ,$user, $mdp, $nomBDD))
	{
		echo " vous etes connecter ";
	}
		// Si la connexion a réussi on va insérer les clients dans la BDD
		$requete="INSERT INTO amour (couple, pleure, trompé, manipule, goumin) 

		VALUES ('$couple','$pleurer','$trompé','$manipule','$goumin')";

		if (!mysqli_query($connexion, $requete)) {
			echo "Erreur";
		}
		 $resultat = mysqli_query($connexion, $requete);

		if ($resultat) {
        echo " Utilisateur ajouté avec succès !";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }

?>

