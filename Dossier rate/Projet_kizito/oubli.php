

<?php
include 'conf.php';
session_start();
if (isset($_POST['email']))
{


     //récupération email
$lemail=$_POST['email'];

echo "le formulaire a été envoyé avec comme email la valeur :".$lemail;
    //connexion BDD
    if ($connexion = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD))
         {
            //si la connexion a réussi 1
                echo "connexion BDD réussie !";
            
                //si la connexion a réussi 2


                $requete="Select * from utilisateur WHERE email='$lemail'";

                $resultat = mysqli_query($connexion, $requete);

                $login=0;

                while($donnees = mysqli_fetch_assoc($resultat))

                {

                $login =$donnees['login']; //mettre le nom du champ dans la table

                $mdp =$donnees['motdepasse'];

            }

            // on oublie pas de fermer la connexion 
            mysqli_close ($connexion);
        }

        else // mais elle rate 
        {
            echo 'Erreur'; // on affiche un message d'erreur
        }
                //si la connexion a réussi 2

         




    //je vérifie que l'email est présent dans la BDD
                if($login!=0)
    {
        echo " email trouvé ";
        $message = "Bonjour, voici votre mot de passe pour vous connecter :$mdp";
        echo $message;
        mail($lemail, 'Mot de passe oublié',$message);
    }
        else {
            echo "email non présent";
        }

    //si présent = envoi email avec le mot de passe





    //sinon = message erreur

}

else

{

?>



            <form method ="post">
            Saisir votre email : <input type = "email" name ="email"> <br>
            <input type = "submit" value = "OK" name="bouton_email">
            </form>


<?php

}

?>




