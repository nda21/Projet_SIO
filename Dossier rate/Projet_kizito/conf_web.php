<?php 
$serveurBDD = "localhost";
$userBDD ="u937355202_LUZAYDAYKizito";
$mdpBDD="Luzay4170&";
$nomBDD="u937355202_LUZAYDAYBDD";
$charset = 'utf8mb4';

$dsn = "mysql:host=$serveurBDD;dbname=$nomBDD;charset=$charset"; // ✅ bon format

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Affichage des erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $connexion = new PDO($dsn, $userBDD, $mdpBDD, $options); // ✅ Utilise $dsn
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit;
}

?>

?>