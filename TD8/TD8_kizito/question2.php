<?php

session_start();
include "conf.php";
//si on a cliqué sur le bouton connexion
if (isset($_POST["btn_connexion"])) 
{
	$permis = $_POST['permis']; 
	$dix = $_POST['dix']; 
	$petit = $_POST['petit'];
	$macron =$_POST['macron'];
}

        echo " bonjour Monsieur/Madame ".$_SESSION['nom'];
        
	
	// on se connecte à MySQL 
	if($connexion = mysqli_connect($serveur ,$user, $mdp, $nomBDD))
	{
		echo " vous etes connecter ";
	}
		// Si la connexion a réussi on va insérer les clients dans la BDD
		$requete="INSERT INTO personnel (permifié,dix,reve,regret,num_utilisateur) 

		VALUES ('$permis','$dix','$petit','$macron',NULL)";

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

<h1> Serie de question 2 </h1>

<FORM method="POST" action="question3.php">
Avez vous déja été en couple ? (préciser combien de fois ) : <textarea id="message" name="couple" rows="5" cols="40" placeholder="Écrivez votre texte ici...">

</textarea><br> 
Avez vous deja pleurer pour un humain ( idiot(e)) : <textarea id="message" name="pleurer" rows="5" cols="40" placeholder="Écrivez votre texte ici...">

</textarea><br> 

Avez vous deja trompé ( préciser combien de fois ) :  <textarea id="message" name="trompé" rows="5" cols="40" placeholder="Écrivez votre texte ici...">

</textarea><br> 
Avez vous deja manipule ? : <textarea id="message" name="manipule" rows="5" cols="40" placeholder="Écrivez votre texte ici...">
</textarea>

Si vous avez deja été en goumin quel etait votre music à ce moment là 
(donner le titre et l'artiste ) :<textarea id="message" name="goumin" rows="5" cols="40" placeholder="Écrivez votre texte ici..."></textarea>

<br> 
<input type="submit" value="OK" name="btn_connexion">
</FORM>