<?php

$nom = $_POST['nom'];
$genre = $_POST['genre'];
$login = $_POST["login"];
$mdp = $_POST["mdp"];
$categorie = $_POST['categorie'];

// Détermine le coût selon la catégorie
switch ($categorie) {
    case "cadre":
        $cout = 50;
        break;
    case "ouvrier":
        $cout = 10;
        break;
    case "sans emploi":
        $cout = 0;
        break;
    default:
        $cout = 20;
        break;
}

echo "<h3>Bonjour $genre $nom,</h3>
      <p>Coût d'inscription : $cout €</p>";

// Bouton confirmer pour passer à la page de confirmation
echo "<form method='post' action='confirmer.php'>
        <input type='hidden' name='login' value='$login'>
        <input type='hidden' name='mdp' value='$mdp'>
        <input type='hidden' name='genre' value='$genre'>
        <input type='hidden' name='nom' value='$nom'>
        <input type='hidden' name='categorie' value='$categorie'>
        <input type='hidden' name='cout' value='$cout'>
        <input type='submit' value='Confirmer'>
      </form>";
?>