<!-- confirmer.php -->
<?php
// Récupérer les données envoyées par POST
$nom = $_POST['nom'];
$genre = $_POST['genre'];
$login = $_POST['login'];
$mdp = $_POST['mdp'];
$categorie = $_POST['categorie'];
$cout = $_POST['cout'];

// Afficher un message de confirmation
echo "<h2>Inscription validée !</h2>";
echo "<p>Merci pour votre inscription. Voici un résumé de vos informations :</p>";

// Résumer les informations
echo "<ul>";
echo "<li><strong>Login:</strong> $login</li>";
echo "<li><strong>Mot de passe:</strong> $mdp</li>";  // Afficher le mot de passe en clair n'est pas sécurisé, donc dans un vrai projet vous devriez utiliser un hash.
echo "<li><strong>Genre:</strong> $genre</li>";
echo "<li><strong>Nom:</strong> $nom</li>";
echo "<li><strong>Catégorie:</strong> $categorie</li>";
echo "<li><strong>Coût d'inscription:</strong> $cout €</li>";
echo "</ul>";
?>