


<?php
session_start();
include 'conf.php';
if (isset($_POST['send_con']))
{
    echo "ok";


$nom=$_POST['nom'];
$prenom = $_POST['prenom'];
$tel = $_POST['tel'];
$login = $_POST['login'];
$email = $_POST['email'];
$id = $_SESSION['id'];

$connexion = mysqli_connect($serveurBDD,$userBDD,$mdpBDD,$nomBDD);
$requete = "UPDATE `utilisateur` SET
                    `utilisateur`= '$nom'
                    `prenom` = '$prenom', 
                        `tel` = '$tel', 
                        `login` = '$login', 
                        `email` = '$email' 
                        WHERE `utilisateur`.`num` = $id"; 
 
        if(!mysqli_query($connexion,$requete)) 
            {
            echo "erreur";
            }
        else //si possibilit� de faire la requete :
            {
           echo "Mise � jour effectu�";
            }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Stages</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
        /* Styles généraux */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        /* Conteneur du formulaire */
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
            font-size: 28px;
            font-weight: 600;
        }
        
        /* Groupes de formulaire */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #34495e;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        .form-group input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        /* Bouton de soumission */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            background-color: #2980b9;
        }
        
        /* Messages de confirmation/erreur */
        .message {
            padding: 12px;
            margin: 20px 0;
            border-radius: 6px;
            text-align: center;
            font-weight: 500;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
                margin: 15px;
            }
            
            .form-container h2 {
                font-size: 24px;
            }
        }
    </style>
<body>

<?php

//*************************
//****** si il y a une valeur de session Login cela signifie que la connexion est pr�sente
//*************************
if (isset($_SESSION["Slogin"]))
 
    {
        $id = $_SESSION["Sid"];
   

        //on pr�pare la connexion avec les variables mis dans le fichier conf
        $connexion = mysqli_connect($serveurBDD,$userBDD,$mdpBDD,$nomBDD);

         //*************************
        //****** selection de tous les champs de la table UTILISATEUR en faisant une restriction sur le login 
        //*************************
        $requete="Select * from utilisateur WHERE num = '$id'"; //on initialise la requ�te
        $resultat = mysqli_query($connexion, $requete); // on ex�cute la requ�te dans la variable resultat
       
        while($donnees = mysqli_fetch_assoc($resultat)) // pour chaque ligne dans la requ�te je stock �a dans un tableau $donnees avec comme colonne le nom des champs de la requ�te SQL
         {
    
            $nom = $donnees['nom'];
          
            $prenom = $donnees['prenom'];
            $tel = $donnees['tel'];
            $login = $donnees['login'];
            $email = $donnees['email'];
         }
   
         ?>
         <!-- FORMULAIRE avec les donn�es de l'utilisateur' -->
     
         <section id="formulaire" class="form-container">
            <h2>Information Personnelle</h2>
            <form action="perso.php" method="post">
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" name="nom" value="<?php echo $nom ?>">
                </div>
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" value="<?php echo $prenom ?>">
                </div>
                <div class="form-group">
                    <label>Tel :</label>
                    <input type="text" name="tel" value="<?php echo $tel ?>">
                </div>
                <div class="form-group">
                    <label>Login :</label>
                    <input type="text" name="login" value="<?php echo $login ?>">
                </div>
                <div class="form-group">
                    <label>Email :</label>
                    <input type="text" name="email" value="<?php echo $email ?>">
                </div>
               
                <button type="submit" class="btn-submit" name="envoi_info" value="1">Mettre à jour</button>
            </form>
        </section>


         <?php
    }


?>

</body>
</html>
