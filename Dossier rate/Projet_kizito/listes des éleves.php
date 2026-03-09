<?php
session_start();
include "conf.php"; // Ici, $connexion est un objet PDO

if (!isset($_SESSION['Sid'])) {
    exit();
}

try {
    // Requête SQL pour récupérer les utilisateurs dont le type = 0 (élève)
    $sql = "SELECT num, prenom, nom FROM utilisateur WHERE type = 0 ORDER BY prenom, nom";

    // Prépare la requête SQL avec PDO (sécurisé contre injections SQL)
    $stmt = $connexion->prepare($sql);

    // Exécute la requête
    $stmt->execute();

    // Récupère tous les résultats sous forme de tableau associatif
    $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {

    // Si une erreur survient lors de la requête, on affiche un message d'erreur
    die("Erreur lors de la récupération des élèves : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des élèves</title>
    <style>
        <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 20px;
        color: #333;
    }

    h2 {
        color: #2c3e50;
        text-align: center;
    }

    table {
        width: 60%;
        margin: 20px auto;
        border-collapse: collapse;
        background-color: #ffffff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    th, td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    th {
        background-color: #2980b9;
        color: white;
        text-transform: uppercase;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    .liens {
        text-align: center;
        margin-top: 30px;
    }

    .liens a {
        display: inline-block;
        margin: 10px;
        padding: 10px 20px;
        text-decoration: none;
        color: white;
        background-color: #3498db;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .liens a:hover {
        background-color: #2980b9;
    }
</style>

        
        
        
    </style>
</head>
<body>

<h2>Liste des élèves</h2>

<table>
    <tr>
        <th>Prénom</th>
        <th>Nom</th>
        
    </tr>

    <?php foreach ($eleves as $eleve) : ?>
        <tr>
            <td><?= htmlspecialchars($eleve['prenom']) ?></td>
            <td><?= htmlspecialchars($eleve['nom']) ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<br><div class="liens">
        <a href="liste complete.php">Voir la liste des compte-rendus</a><br><br>
        <a href="accueil.php">Retourner à l'accueil</a>
    </div>
    
</body>
</html>