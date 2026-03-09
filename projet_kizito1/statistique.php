<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Stages</title>
    <link rel="stylesheet" href="style.css">
</head>
<header>

      <nav class="menu">
            <div class="logo">Administrateur</div>
            <a href="index.php?deco=1"> <button type=submit class="btn-deconnexion"> DECONNEXION </button> </a>
             <div class="menu-buttons">
                         <button class="btn-menu" onclick="window.location.href='accueil.php'">Accueil</button>
            </div>
        </nav>
         
       
       
    </header>

<?php
session_start();
include '_conf.php'; // Ici, $connexion est un objet PDO

if (!isset($_SESSION["id"])) {
    exit();
}

try {
    // Connexion à la base de données avec MySQLi
    $connexion = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);

    if (!$connexion) {
        throw new Exception("Erreur de connexion : " . mysqli_connect_error());
    }

    // Requête principale
$sql = "SELECT u.num, u.nom, u.prenom, COUNT(c.num) as nombre_cr 
        FROM utilisateur u 
        LEFT JOIN cr c ON u.num = c.num_utilisateur
        WHERE u.type = 0 
        GROUP BY u.num, u.nom, u.prenom
        ORDER BY u.prenom, u.nom";

$stmt = $connexion->prepare($sql);
$stmt->execute();
$resultats = $stmt->get_result(); // mysqli

// Tableau HTML pour les utilisateurs
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Num</th><th>Nom</th><th>Prénom</th><th>Nombre CR</th></tr>";
while($row = $resultats->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['num']."</td>";
    echo "<td>".$row['nom']."</td>";
    echo "<td>".$row['prenom']."</td>";
    echo "<td>".$row['nombre_cr']."</td>";
    echo "</tr>";
}
echo "</table>";

// Deuxième requête pour le total
$total = "SELECT COUNT(*) as total FROM cr";
$stmt_total = $connexion->prepare($total);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_cr = $result_total->fetch_assoc(); // recupere la ligne de resultalt 
echo "Total CR : " . $total_cr['total'];




// Affichage du total
echo "<p><strong>Total CR :</strong> " . $total_cr['total'] . "</p>";



    // Récupération des résultats
    $result = $stmt->get_result(); // Récupère un objet mysqli_result


} catch (Exception $e) {
    die("Erreur lors de la récupération des élèves : " . $e->getMessage());
}


?>


