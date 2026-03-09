<?php
// Début du chronométrage
$t1 = microtime(true);

$config = require __DIR__ . '/conf.php';

// Connexion PDO
$dsn = "mysql:host=$serveurBDD;charset=$nomBDD";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $userBDD, $mdpBDD, $options);
} catch (PDOException $e) {
    die("Erreur connexion PDO : " . $e->getMessage() . PHP_EOL);
}

// Création et sélection DB
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['db']}` CHARACTER SET {$config['charset']}");
    $pdo->exec("USE `{$config['db']}`");
} catch (PDOException $e) {
    die("Erreur création/selection DB : " . $e->getMessage() . PHP_EOL);
}

// Création table
$table = $config['table'];
$createSql = "
CREATE TABLE IF NOT EXISTS `$table` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mdp VARCHAR(255) NOT NULL,
  empreinte VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$pdo->exec($createSql);

$insertSql = "INSERT INTO `$table` (mdp, empreinte) VALUES (:mdp, :empreinte)";
$stmt = $pdo->prepare($insertSql);

function generate_random_password(int $length = 12): string {
    $bytes = random_bytes((int)ceil($length * 3 / 4));
    $b64 = base64_encode($bytes);
    $clean = preg_replace('#[+/=]#', '', $b64);
    while (strlen($clean) < $length) {
        $clean .= preg_replace('#[+/=]#', '', base64_encode(random_bytes(6)));
    }
    return substr($clean, 0, $length);
}

$rows = (int)$config['rows'];
$inserted = 0;

try {
    $pdo->beginTransaction();
    for ($i = 0; $i < $rows; $i++) {
        $mdp = generate_random_password(12);
        $empreinte = hash('sha256', $mdp);
        $stmt->execute([
            ':mdp' => $mdp,
            ':empreinte' => $empreinte
        ]);
        $inserted++;
        if (($i + 1) % 100 === 0) {
            echo ($i + 1) . " / $rows\r\n";
        }
    }
    $pdo->commit();
    echo "Terminé : $inserted enregistrements insérés dans la table `$table`.\n";
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Erreur pendant l'insertion : " . $e->getMessage() . PHP_EOL);
}

// Calcul durée
$temps = (float) microtime(true) - (float) $t1;
echo "Durée exécution = $temps secondes\n";
