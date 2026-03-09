<?php 
// le fichier qui permet de me connecter à ma BDD
include "conf.php";

//pour la page apres faire plus tard 
// if (isset ($_POST['sen_dond'])){
//  echo "Vous deconnecter";  header ('Localisation: index.php')
//  session_destroy();}


// Programmme (requete qui permet de me connecter à ma base de donner)
$bdd= mysqli_connect($serveurBDD,$userBDD,$mdpBDD,$nomBDD);

// si la requete fonctionne afficher Reussi
if($bdd) {
    echo " Connexion reussi";
}
// si elle ne fonctionne pas afficher Erruer
else {
    echo "Erreur de connexion";
}

// recuperationde valeur avec la method post
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$login = $_POST['login'];
$mdp= $_POST['mdp'];
$date_of_birth = $_POST['date_of_birth'];
$role = $_POST['role'];

echo" Bonjour Monsieur $nom , $prenom, $login, $date_of_birth , $mdp, $role ";

$sql = "INSERT INTO forkizto  (nom, prenom, login, mdp, date_of_birth, role)
            VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $bdd->prepare($sql);

if (!$stmt) {
    echo "Erreur de prepa" . $bdd->error;
}

// ✅ Liaison des paramètres
$stmt->bind_param("ssssss", $nom, $prenom, $login, $mdp, $date_of_birth, $role);

// ✅ Exécution
if ($stmt->execute()) {
    echo "Insertion réussie !";
} else {
    echo "Erreur lors de l'insertion : " . $stmt->error;
}

?>

<!-- plus tard -->

<body>
    <a href = "index.php" > ← retour </a>
</body>