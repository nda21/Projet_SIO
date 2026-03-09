<?php
include 'conf.php';
// Inclut le fichier de configuration contenant les informations de connexion à la base de données
session_start();

// Vérifie si un email a été envoyé via le formulaire (méthode POST)
if (isset($_POST['email'])) {

    //  Stocke l'email reçu depuis le formulaire dans une variable
    $lemail = $_POST['email'];

    // Affiche un message de confirmation avec l'email saisi
    echo "Le formulaire a été envoyé avec comme email la valeur : " . $lemail . "<br>";

    // Tente de se connecter à la base de données avec les identifiants définis dans conf.php
    if ($connexion = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD)) {

        // Affiche un message si la connexion est réussie
        echo "Connexion BDD réussie !<br>";

        // Prépare une requête SQL pour chercher un utilisateur ayant cet email
        $requete = "SELECT * FROM utilisateur WHERE email='$lemail'";

        // Exécute la requête SQL
        $resultat = mysqli_query($connexion, $requete);

        // Récupère le premier résultat sous forme de tableau associatif
        $utilisateur = mysqli_fetch_assoc($resultat);

        // Vérifie si un utilisateur a été trouvé
        if ($utilisateur) {
            echo "Email trouvé.<br>";


            // Génère un mot de passe temporaire aléatoire de 10 caractères
            $nouveau_mdp = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 10);

            // Hache le mot de passe généré avec l'algorithme MD5
            $mdp_hache = hash('md5', $nouveau_mdp);

            // Prépare une requête SQL pour mettre à jour le mot de passe dans la base de données
            $requete_update = "UPDATE utilisateur SET motdepasse='$mdp_hache' WHERE email='$lemail'";

            // Exécute la mise à jour et vérifie si elle a réussi
            if (mysqli_query($connexion, $requete_update)) {
                echo "Mot de passe mis à jour en base.<br>";

                // Envoi du mail avec le mot de passe 
                $message = "Bonjour,\n\nVoici votre nouveau mot de passe temporaire : $nouveau_mdp\n\nPensez à le modifier dès votre connexion.";

                // Envoie de l'email à l'utilisateur
                mail($lemail, 'Réinitialisation de votre mot de passe', $message);

                // Affiche un message de confirmation
                echo "Un email contenant le nouveau mot de passe a été envoyé.";
                    } else {
                
                // Affiche une erreur si la mise à jour a échoué
                echo "Erreur lors de la mise à jour du mot de passe.";
            }
        } else {
            // Affiche un message si aucun utilisateur n'a été trouvé avec cet email
            echo "Email non présent.";
        }

        // Fermeture de la connexion
        mysqli_close($connexion);
    } else {

        // Affiche une erreur si la connexion à la base de données a échoué
        echo "Erreur de connexion à la BDD.";
    }
} else {
?>
<style>
    form {
        width: 300px;
        margin: 50px auto;
        padding: 20px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    form label, form input[type="email"] {
        display: block;
        width: 100%;
        margin-bottom: 10px;
        font-size: 14px;
        color: #333;
    }

    form input[type="email"] {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }

    form input[type="email"]:focus {
        border-color: #3498db;
        outline: none;
    }

    form input[type="submit"] {
        background-color: #3498db;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        font-size: 16px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    form input[type="submit"]:hover {
        background-color: #2980b9;
    }
</style>





    <form method="post">
        Saisir votre email : <input type="email" name="email" required> <br>
        <input type="submit" value="OK" name="bouton_email">
    </form>
<?php
}
?>
