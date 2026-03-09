<?php
// Démarre une session pour stocker les données de l'utilisateur
session_start() ;

// Inclusion du fichier de configuration contenant les informations de connexion à la base de données
include 'conf.php';

// Vérifie si l'utilisateur a cliqué sur "se déconnecter"
if (isset($_POST['send_deco']))
{
    // Message de confirmation
    echo "deconnexion réussi";
    session_destroy();
}

// Tente de se connecter à la base de données
if ($bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD))

     {//si la connexion a réussi 
        echo "connexion BDD réussie !";
}
else //mais si elle rate.. 

{
    // Si la connexion échoue, affiche un message d'erreur
    echo 'Erreur';// On affiche une message d'erreur. 
}
//à partir de <Doctype html> c'est ap1.2
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Encodage des caractères -->
    <meta charset="UTF-8">

     <!-- Permet l'adaptation sur mobiles/tablettes -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Connexion</title>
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
            text-align: center;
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
        .links {
            margin-top: 10px;
        }
        .links a {
            text-decoration: none;
            color: blue;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Connexion</h2>
        
        <form action="accueil.php" method="POST" onsubmit="return validateLoginForm()">
            Login <input type="text" name="login" placeholder="Login" required><br>
            Mot de passe <input type="password" name="mdp" placeholder="Mot de passe" required>
            <button type="submit" name = "send_con" value ="Ok">Se connecter</button>
        </form>
        </form>
        <div class="links">
            <a href="Oubli_mdp_hacher.php">Mot de passe oublié ?</a> | 
            <a href="inscription.php">S'inscrire</a>
        </div>
    </div>

    <!-- JavaScript pour vérifier que les champs sont remplis -->
    <script>

        function validateLoginForm() {
        // Récupère les valeurs saisies (Note : les ID ne sont pas définis dans les champs input)
            var login = document.getElementById("login").value;
            var password = document.getElementById("password").value;

            // Vérifie que les champs ne sont pas vides
            if (login.trim() === "" || password.trim() === "") {
                alert("Veuillez remplir tous les champs.");
                return false; // Empêche l'envoi du formulaire
            }
            return true;
        }
    </script>
</body>
</html>