

<?php
// Démarre une session pour gérer les données utilisateur
session_start() ;

// Inclut le fichier contenant les informations de connexion à la base de données
include 'conf.php';

// Vérifie si le formulaire de connexion a été soumis
if (isset($_POST['send_con']))
{
  // Affiche un message indiquant que le formulaire a été soumis
  echo "Formulaire envoyé";

  // Récupère les données du formulaire (login et mot de passe)
    $login = $_POST['login'];
    $mdp= $_POST['mdp'];
    //$mdp =md5($mdp);
    
    // Tente de se connecter à la base de données
      if ($connexion = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD)) {


        // Prépare la requête pour vérifier si les identifiants sont correct
      
      $requete="Select * from utilisateur WHERE login='$login' and motdepasse ='$mdp'";


                //echo $requete; 
               

                // Exécute la requête
                $resultat = mysqli_query($connexion, $requete);

              // Initialise une variable pour détecter si l'utilisateur a été trouvé
                $trouve=0;


                // Parcourt les résultats de la requête (s'il y en a)
                while ($donnees = mysqli_fetch_assoc($resultat))
                {
                  // Si un utilisateur est trouvé, on enregistre ses données dans la session
                  $trouve=1;
                  $_SESSION['Sid'] =$donnees ['num'];
                  $_SESSION['Slogin'] =$donnees['login'];
                  $_SESSION['Stype'] =$donnees['type'];
                }

                // Affiche un message selon que l'utilisateur ait été trouvé ou non
                if($trouve==1)
                {
                echo "connexion réussie";
                }
                else {
                  echo "login/password pas trouvé";
                      }

                    }

                }

?>

<?php
// Vérifie si l'utilisateur est connecté (session active)
if (isset($_SESSION['Sid']))
{
  // Affiche un message de confirmation avec le nom de login
  echo "toujours connecté en tant que ".$_SESSION['Slogin'];

  // Lien vers la page perso
  echo "<br> <a href='persoo.php'>lien vers mes infos persos </a>";
  

?>


<style>
  form {
    text-align: center;
    margin-top: 30px;
  }

  input[type="submit"] {
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 12px 25px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  input[type="submit"]:hover {
    background-color: #c0392b;
  }
</style>


<form method="post" action="index.php">
  <input type = "submit" value = "se deconnecter" name="send_deco">
  </form


<?php
}
else
{
  // Si l'utilisateur n'est pas connecté, message d'erreur et lien vers la page de connexion
  echo"La connexion est perdue, veuillez revenir à la <a href ='index.php'> page d'index </a> 
  pour vous reconnecter";
}
?>

<?php
  // PARTIE PROF
  if(isset($_SESSION['Stype'])==1)
  {
    // Affiche la partie  professeurs
    echo"<hr> PARTIE PROF <br>";
    echo "bienvenue ".$_SESSION['Slogin'];
    echo "<br>";
    // CSS pour styliser les liens du menu professeur
    echo "<style>
  .menu-liens {
    text-align: center;
    margin-top: 40px;
  }

  .menu-liens a {
    display: inline-block;
    margin: 10px;
    padding: 12px 20px;
    text-decoration: none;
    background-color: #3498db;
    color: white;
    border-radius: 6px;
    font-size: 16px;
    transition: background-color 0.3s ease;
  }

  .menu-liens a:hover {
    background-color: #2980b9;
  }
</style>
";
// Affiche les liens vers les pages de gestion (CR, élèves)
    echo "<div class='menu-liens'>";
echo "<a href='liste complete.php'>Liste de l’ensemble des CR</a><br>";
echo "<a href='listes des éleves.php'>Liste des élèves</a>";
echo "</div>";

  }


  //PARTIE ELEVE
  else {
    // Partie réservée aux élèves
    echo "<hr> PARTIE ELEVE <br>";
    echo "bienvenue  ".$_SESSION['Slogin'];
    echo "<br>";
    // Affiche un menu en HTML pour les élèves
    echo "  <html lang=fr>
    <head>
      <meta charset=UTF-8>
      <title>Menu des comptes rendus</title>
      <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f7fa;
        margin: 40px;
        color: #2c3e50;
    }

    h1 {
        text-align: center;
        color: #34495e;
        margin-bottom: 30px;
    }

    ul {
        list-style: none;
        padding: 0;
        max-width: 400px;
        margin: auto;
    }

    ul li {
        margin: 15px 0;
    }

    ul li a {
        display: block;
        background-color: #3498db;
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 6px;
        text-align: center;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    ul li a:hover {
        background-color: #2980b9;
    }
</style>

    </head>
    

    <body>
      <h1>Menu</h1>
      <ul>
    <li><a href='liste des contenus.php'>Accéder à la liste des comptes rendus</a></li>
    <li><a href='Cr.php'>Créer / Modifier un compte rendu</a></li>
    <li><a href='#commentaires'>Commentaires</a></li>
  </ul>
</body>
</html>
";
  }

  ?>
