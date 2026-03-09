<?php
// Fonction SESSION qui permet que l'utilisateru ce connecte à la page web 
session_start();
//fichier qui detient les informations de la BDD
include "conf.php";

// On verifie si la données est bien envoyer à notre page 
if (isset($_POST['sen_cond'])) {
  // declaration de variable
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];

    // Connexion à la BDD
    $bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);

    // Chercher les informations de l'utilisateur dans la BDD
    if ($bdd) {
        $requete = "SELECT * FROM forkizto WHERE login='$login' AND mdp='$mdp'";
        $resultat = mysqli_query($bdd, $requete);
        

        $trouve=0;
        // Déclaration de variable de SESSION pour sauvegarder les donnes de l'utilisateur / Si un utilisateur est trouvé, on enregistre ses données dans la session
        while ($donnees = mysqli_fetch_assoc($resultat)) {
          $trouve = 1;
            $_SESSION['Slogin'] = $donnees['login'];
            $_SESSION['Snum'] = $donnees['num'];
            $_SESSION['Srole'] = $donnees['role'];
            $_SESSION['Snom'] = $donnees['nom'];
            
        } 
        if ($trouve==1)
        {
          echo "Connexion réussie<br>";
            // Afficher login introuver si la donnes pas trover
        }
        else {
          echo "Login ou mot de passe incorrect<br>";
        }
    } 
    else {
        echo "Erreur BDD<br>";
    }
}

// Affichage de la session
if (isset($_SESSION['Snum'])) {
    echo "Vous êtes connecté : " . $_SESSION['Slogin'];
} else {
    echo "Vous n'êtes pas connecté.";
}
?>
 <form   action = "index.php"  method = "POST"><br>
  <input type="submit" value ="Deconnexion" name ="send_deco">
</form>



<?php
// Partie Héros

if (isset($_SESSION['Srole']) && $_SESSION['Srole'] == 'héros') {
  echo "Bonjour mon héros " .$_SESSION['Snom'], " Bienvenue sur votre page d'acceuil <br> <br>
  Il arrive un moment où chacun se demande quel est le sens de ce qu’il fait, pourquoi il est là, et ce qu’il pourrait devenir. Devenir un héros, ce n’est pas porter une cape ni sauver le monde entier
   — c’est avoir le courage d’agir quand d’autres hésitent, de défendre ce qui est juste même quand c’est difficile. C’est tendre la main, se relever après l’échec, et inspirer ceux qui n’ont plus d’espoir.
    Un héros ne naît pas extraordinaire — 
  il le devient, en choisissant chaque jour de faire la différence, même dans les plus petits gestes. Et si ce héros, c’était toi ? <br>
  
    <a href = 'contenus_des_prisonnier'> Acceder au contenus des prisonnier </a>";




}

// Partie Méchant 
else {
  echo "Bonjour mechant" .$_SESSION['Snom'], " Votre role est " .$_SESSION['Srole'], " <br> <br>
  Ils m'ont ignoré, rejeté, oublié. Pendant que le monde fermait les yeux, moi, j'observais, j'apprenais… et j'attendais. Ce que les autres appellent mal, 
  je l'appelle clarté. Car la vérité, c’est que l’ordre naît du chaos, et que seul celui qui n’a plus peur de brûler les règles peut réellement les réécrire. Je ne cherche pas la gloire — je veux qu’ils comprennent, qu’ils ressentent ce que j’ai enduré. Le héros veut sauver ce monde… moi,
   je veux le forcer à évoluer. Et quand la poussière retombera, ils sauront tous que je n’étais pas leur ennemi. J’étais leur réveil. <br>
    <a href = 'contenus_des_prisionner.php'> Acceder à mon contenus </a>";
}






?>
