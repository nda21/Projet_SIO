<?php
include "conf.php";
session_start();


//si on a cliqué sur le bouton connexion
if (isset($_POST["btn_connexion"])) 
{
	$login = $_POST['login']; 
	$password = $_POST['pwd']; 
	$nom = $_POST['nom'];
	$prenom =$_POST['prenom'];
	$profesion = $_POST['profession'];
	$permis = $_POST['permis']; 
	$dix = $_POST['dix']; 
	$petit = $_POST['petit'];
	$macron =$_POST['macron'];
	$couple = $_POST['couple']; 
	$pleurer = $_POST['pleurer']; 
	$trompé = $_POST['trompé'];
	$manipule =$_POST['manipule'];
    $goumin =$_POST['goumin'];
	$personne1 =$_POST['personne1'];
	$personne2 = $_POST['personne2'];
	$personne3 = $_POST['personne3'];
	$personne4 = $_POST['personne4'];
	$personne5 = $_POST['personne5'];
}

			$_SESSION['nom']=$nom;
				$_SESSION['login']=$login;

				 
				

			echo " bonjour monsieur ".$_SESSION['nom'];

	
	// on se connecte à MySQL 
	if($connexion = mysqli_connect($serveur ,$user, $mdp, $nomBDD))
	{
		echo "vous etes connecter ";
	}
		// Si la connexion a réussi on va insérer les clients dans la BDD
		$requete="INSERT INTO utilisateur (num,nom,prenom,login,password,profession,permifié,dix,reve,macron,num_utilisateur,dilemme, pleure, folie, brucelee, bmw, matuidi,devine ,devine2, devine3 ,devine4 ) 

		VALUES (NULL,'$nom','$prenom','$login','$password','$profesion','$permis','$dix','$petit','$macron',NULL,'$couple','$pleurer','$trompé','$manipule','$goumin','$personne1','$personne2','$personne3','$personne4','$personne5')";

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
