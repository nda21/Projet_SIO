
<?php
session_start();
include "conf.php";

if(!isset($_SESSION['Snum'])){
    echo "Vous n'êtes pas connecté";
    exit;
}

$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);

if ($bdd){
    echo "Vous êtes connecté à la BDD";
}
else{
    echo "Non connecté - erreur de base de données";
    exit;
}

// Declaration des variables
$num = "";
$description = isset($_POST['description']) ? $_POST['description'] : "";
$date_of_creation = date('Y-m-d');
$num_utilisateur = $_SESSION['Snum'];

// Savoir si le contenu est présent dans la BDD
$sql = "SELECT * FROM cr WHERE num_utilisateur = ? AND date_of_creation = ?";
$stmt = $bdd->prepare($sql);
$stmt->bind_param("ss", $num_utilisateur, $date_of_creation);
$stmt->execute();
$result = $stmt->get_result();
$cr = $result->fetch_assoc();

if($cr){
    $sql = "UPDATE cr SET description = ?, date_of_creation = ? WHERE num = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->bind_param("sss", $description, $date_of_creation, $cr['num']);
    $stmt->execute();
}
else{
    $sql = "INSERT INTO cr (description, date_of_creation, num_utilisateur) VALUES (?, ?, ?)";
    $stmt = $bdd->prepare($sql);
    
    if(!$stmt){
        echo "Erreur pour insert";
    }
    else {
        echo "OK";
    }
    
    $stmt->bind_param("sss", $description, $date_of_creation, $num_utilisateur);
    $stmt->execute();
}





?>

<html>
    <body>
        <form action = "contenus_des_prisionner.php" method ="POST">
        <textarea name="description" rows="6" cols="50" required></textarea><br><br>
        <input type ="submit" value="Sauvegarder">
</form>


<a href="accueil.php"> Retour à l'accueil</a>