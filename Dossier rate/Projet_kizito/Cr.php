<?php
session_start();
include 'conf.php';

// Vérifie si l'utilisateur est connecté (présence de la variable de session 'Sid'
if (!isset($_SESSION['Sid'])) {
    echo "Erreur : utilisateur non connecté.";
    exit;// Interrompt le script si l'utilisateur n'est pas connecté
}


// Initialisation des variables
$erreur = "";               // Pour afficher un message d'erreur éventuel
$description = "";              // Contenu du compte-rendu
$date = date('Y-m-d'); // Par défaut : aujourd'hui
$num_utilisateur = $_SESSION['Sid']; // Numéro de l'utilisateur connecté


// Si la requête est envoyée en POST (formulaire soumis)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Traiter les données envoyées par un formulaire
    $description = $_POST['description'];
    $date = $_POST['date'];
    $datetime = date('Y-m-d H:i:s');

    
    // Vérifie si un compte-rendu existe déjà pour cette date et cet utilisateur
    $sql = "SELECT num FROM cr WHERE DATE(date) = ? AND num_utilisateur = ?";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([$date, $num_utilisateur]);
    $cr = $stmt->fetch(); // Récupère le premier compte-rendu trouvé (s'il existe)

    if ($cr) {
        // Si un CR existe déjà, on le met à jour
        $sql = "UPDATE cr SET description = ?, datetime = ? WHERE num = ?";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([$description, $datetime, $cr['num']]);
    } else {
        // Sinon, on en crée un nouveau
        $sql = "INSERT INTO cr (date, description, vu, datetime, num_utilisateur) VALUES (?, ?, 0, ?, ?)";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([$date, $description, $datetime, $num_utilisateur]);
    }
        // Redirection après traitement vers la page de liste
    header("Location: liste des contenus.php"); // permet de me rediriger vers cette page 
    exit();
}

// Si une date est transmise via l'URL (?date=...)

if (!empty($_GET['date'])) {
    $date = $_GET['date'];

    // Recherche du compte-rendu existant pour cette date et cet utilisateur
    $sql = "SELECT description FROM cr WHERE DATE(date) = ? AND num_utilisateur = ?";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([$date, $num_utilisateur]);
    $cr = $stmt->fetch();

    if ($cr) {
        // Si un CR existe, on pré-remplit la zone de texte
        $description = $cr['description'];
        $stmt_update = $connexion->prepare("UPDATE cr SET description = '$description', titre = '$titre' WHERE num_utilisateur = '$user_id' AND date = '$datecr'");
  
    if ($stmt_update->execute()) {
        echo "Votre compte rendu a été modifié.";
    } else {
        echo "Erreur lors de la modification : " . htmlspecialchars($stmt_update->error);
    }
    $stmt_update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer / Modifier un Compte-Rendu</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        color: #2c3e50;
        padding: 30px;
    }

    h2 {
        text-align: center;
        color: #34495e;
        margin-bottom: 30px;
    }

    form {
        background-color: #ffffff;
        max-width: 600px;
        margin: 0 auto;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    input[type="date"],
    textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
    }

    input[type="submit"] {
        background-color: #3498db;
        color: white;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        border-radius: 5px;
        margin-top: 20px;
        cursor: pointer;
        width: 100%;
        transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
        background-color: #2980b9;
    }

    .error-message {
        color: #e74c3c;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }

    p a {
        display: block;
        text-align: center;
        margin: 15px auto;
        text-decoration: none;
        color: white;
        background-color: #2ecc71;
        padding: 10px 20px;
        border-radius: 6px;
        width: fit-content;
        transition: background-color 0.3s ease;
    }

    p a:hover {
        background-color: #27ae60;
    }
</style>

</head>
<body>
    <h2>Créer / Modifier un Compte-Rendu</h2>

    <?php if ($erreur): ?>
        <p class="error-message"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action = "Cr.php"> <!--Pour faire exucuter le code de creer du nouveaux contenus il fallait mettre cr -->
        <label for="date">Date :</label><br>
        <input type="date" name="date" id="date" value="<?= htmlspecialchars($date) ?>" required><br><br>

        <label>Description :</label><br>
        <textarea name="description" rows="6" cols="50" required><?= htmlspecialchars($description) ?></textarea><br><br>

        <input type="submit" value="Sauvegarder">
    </form>

    <p><a href="liste des contenus.php">Accéder à la liste des comptes rendus</a></p>
    <p><a href="accueil.php">Retourner à l'accueil</a></p>

    <script>
    document.getElementById('date').addEventListener('change', function () {
        const selectedDate = this.value;
        window.location.href = "creer_modifier.php?date=" + selectedDate;
    })
    </script>
    </body>
    </html>
