<?php
session_start();
include("conf.php");

// Vérifie si l'utilisateur est connecté (sinon, redirige vers la page de connexion)
if (!isset($_SESSION['Sid'])) { // Redirection
    header("Location: login.php");
    exit(); // Arrêt du script
}




// Récupère l'identifiant de l'utilisateur connecté
$num_utilisateur = $_SESSION['Sid'];

// Prépare une requête SQL pour récupérer tous les comptes-rendus de cet utilisateur
$sql = "SELECT * FROM cr WHERE num_utilisateur = ?";
$stmt = $connexion->prepare($sql); // Prépare la requête avec PDO
$stmt->execute([$num_utilisateur]); // Exécute la requête avec l'ID de l'utilisateur
$comptes_rendus = $stmt->fetchAll(); // Récupère tous les résultats sous forme de tableau
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Comptes-Rendus</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 30px;
        color: #2c3e50;
    }

    h2 {
        text-align: center;
        color: #34495e;
        margin-bottom: 30px;
    }

    table {
        width: 90%;
        margin: 0 auto 40px auto;
        border-collapse: collapse;
        background-color: #ffffff;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #3498db;
        color: white;
        text-transform: uppercase;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    a {
        color: #2980b9;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    p a {
        display: inline-block;
        background-color: #2ecc71;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        transition: background-color 0.3s ease;
        margin: 10px auto;
    }

    p a:hover {
        background-color: #27ae60;
    }

    p {
        text-align: center;
    }
</style>

</head>
<body>
    <h2>Liste des Comptes-Rendus</h2>
    <table border="1">
        <tr>
            <th>Date</th>
            <th>Description</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>

        <?php foreach ($comptes_rendus as $cr): ?>
        <tr>
            <td><?= htmlspecialchars($cr['date']) ?></td>
            <td><?= htmlspecialchars($cr['description']) ?></td>
            <td><a href="Modifier.php?num=<?= $cr['num'] ?>">Modifier</a></td>
            <td><a href="supprimer.php?num=<?= $cr['num'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce compte-rendu ?')">Supprimer</a></td> 
            <!-- La fonction onclick permet de demander à l'utilisateur de confirmer ça décision -->
        </tr>

        <?php endforeach; ?>
    </table>

    <br>
    <p><a href="Cr.php">Créer un nouveau compte-rendu</a></p><br><br><p><a href="accueil.php">Retourner à l'accueil</a></p>
	<style>