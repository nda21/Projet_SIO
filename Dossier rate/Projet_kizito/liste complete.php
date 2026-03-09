<?php
session_start();
include "conf.php";

$pdo = $connexion;


// Requête SQL pour récupérer les comptes rendus avec nom/prénom de l'utilisateur
$sql = "SELECT cr.num, cr.date, cr.description, utilisateur.nom, utilisateur.prenom
        FROM cr
        JOIN utilisateur ON cr.num_utilisateur = utilisateur.num
        ORDER BY cr.date DESC";

try {
    // Exécution de la requête
    $stmt = $pdo->query($sql);
    // Récupère tous les résultats sous forme de tableau associatif
    $comptes_rendus = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // Si erreur, on affiche un message et on arrête le script
    die('Erreur requête : ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des comptes rendus</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    color: #2c3e50;
    margin: 30px;
}

.header {
    text-align: center;
    color: #34495e;
    margin-bottom: 30px;
}

table {
    width: 90%;
    margin: 0 auto 40px auto;
    border-collapse: collapse;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    vertical-align: top;
}

th {
    background-color: #3498db;
    color: white;
    text-transform: uppercase;
}

tr:hover {
    background-color: #f1f1f1;
}

.error-message {
    text-align: center;
    color: #e74c3c;
    font-weight: bold;
    padding: 20px;
}

.liens {
    text-align: center;
    margin-top: 20px;
}

.liens a {
    display: inline-block;
    margin: 10px;
    padding: 10px 20px;
    background-color:rgb(72, 46, 204);
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background-color 0.3s ease;
    font-size: 16px;
}

.liens a:hover {
    background-color: #27ae60;
}

    
    </style>
</head>
<body>
    <h2 class="header">Liste des comptes rendus</h2>

    <table>
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Date</th>
                <th>Description</th>
                <th>Fait par</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($comptes_rendus) > 0): ?>
                <?php foreach ($comptes_rendus as $cr): ?>
                    <tr>
                        <td><?= htmlspecialchars($cr['num']) ?></td>
                        <td><?= htmlspecialchars($cr['date']) ?></td>
                        <td><?= nl2br(htmlspecialchars($cr['description'])) ?></td>
                        <td><?= htmlspecialchars($cr['prenom']) . ' ' . htmlspecialchars($cr['nom']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="error-message">Aucun compte rendu trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
	<br><div class="liens">
        <a href="listes des éleves.php">Voir seulement la liste des élèves</a><br><br>
        <a href="accueil.php">Retourner à l'accueil</a>
    </div>
</body>
</html>