
<?php
session_start();
include 'conf.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

// Récupère les champs du formulaire avec des valeurs par défaut vides si non définis

$nom = $_POST["nom"]?? '';
$prenom = $_POST["prenom"]?? '';
$login = $_POST["login"]?? '';
$email = $_POST["email"]?? '';
$password = $_POST["password"]?? '';
$role = $_POST["role"] ?? ""; // Ici, "role" correspond à "type" dans la BDD
$option = ""; // Ou NULL selon ta BDD




}
// Connexion à la BDD
$connexion = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);

// Vérifie si le formulaire a été soumis
if (!$connexion) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
} else {
    echo '<br>Félicitations, vous êtes connecté à la BDD.<br>';
}

// Préparation de la requête SQL sécurisée
$sql = "INSERT INTO utilisateur (nom, prenom, login, motdepasse, type, email, option, num_stage)
        VALUES (?, ?, ?, ?, ?, ?, NULL, NULL)";

// Préparation de la requête sécurisée
$stmt = mysqli_prepare($connexion, $sql);


// Association des valeurs aux paramètres de la requête
mysqli_stmt_bind_param($stmt, 'ssssis', $nom, $prenom, $login, $option, $password, $email);


// Exécution de la requête
if (mysqli_stmt_execute($stmt)) {
    echo "Inscription réussie !";
} else {
    echo "Erreur lors de l'inscription : " . mysqli_error($connexion);
}
// Fermeture des ressources
mysqli_stmt_close($stmt);
mysqli_close($connexion);


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: darkblue;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Inscription</h2>
       <form action="inscription.php" method="POST" onsubmit="return validateForm()">
    <input type="text" id="nom" name="nom" placeholder="Nom" required>
    <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>
    <input type="email" id="email" name="email" placeholder="Email" required>
    <input type="password" id="password" name="password" placeholder="Mot de passe" required>
    <input type="text" id="login" name="login" placeholder="Login" required>

    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="prof">Prof</option>
        <option value="eleve">Élève</option>
    </select><br>
    

    <button type="submit">S'inscrire</button>
    <a href ="index.php"> Retour à l'accueil</a><br>
    
</form>

    </div>

    <script>
        function validateForm() {
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            if (password.length < 6) {
                alert("Le mot de passe doit contenir au moins 6 caractères.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>


