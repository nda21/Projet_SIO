<?php
// l'utilisateur ce connecte
session_start();
// ce qui permet à l'utilisateur de ce connecter
include("conf.php");

// Vérifie la connection de l'utilisateur et de son conteunus
if (!isset($_SESSION['Sid']) || !isset($_GET['num'])) {
    header("Location: login.php");
    exit();
}

//Variable num_contenus avec la fonction GET qui retour la variable
$num = $_GET['num']; // Le numéro du CR à supprimer


// Les requête SQL pour permettre à l'utilsateur de supprimer son contenus 
try {
    $sql = "DELETE FROM cr WHERE num = ?";

    //requête préparer qui permet d'éviter des injections SQL 
    $stmt = $connexion->prepare($sql);

    // Exucuter la requête SQL 
    $stmt->execute([$num]);

    // Redirection après suppression
    header("Location: liste des contenus.php");
    exit();
} catch (PDOException $e) {
    echo "Erreur lors de la suppression : " . $e->getMessage();
}
?>
