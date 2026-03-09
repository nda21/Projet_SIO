


<?php
 
session_start();

include 'conf.php';


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> HEros ou méchant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (isset($_POST['sen_envoi'])) {
    echo ' ok';
}
else {
    echo ' connexion echoué';
}

 $login = $_POST ['login'] ;
 
 $connexion = new pdo ('mysql:host = localhost;dbname=td8','root','');{
    echo ' connexion reussi';
} 

//requete  parce les mot passe sont pas hacher donc il faut les hacher

if(!empty($_POST['pwd']) ){
    $password = md5($_POST['pwd']) ;
    $stmt = $connexion->prepare('UPDATE personne SET password = ? WHERE login = ?');
    $stmt->execute([$password, $login]);
    echo 'mot passe hacher ';
}
else {
    echo ' mot de passe hacher';
}


// requete 

$stmt = $connexion -> prepare ('SELECT * FROM personne WHERE login = ? AND password = ?');
$stmt -> execute ([$login, $password]);
$user = $stmt -> fetch();

// session qui permet à l'utilisateur de rester connecter 
$_SESSION['login'] = $login;

// restriction 

$trouve = 0 ;

if (!$user){
    echo ' Utilisateur introuvable <br>';

}
else {
    echo ' Utilisateur trouvé <br>';
    // recupération des données dans la base de données 

        $id = $_SESSION['id'] = $user['id'];

        $prenom = $user['prenom'];

     
     

     echo "login =$login et le numero = $id  et le prenom est $prenom";
}
/*while ($donnees = $user ){ // donnees dans ma table BDD 
    $trouve = 1;
     $login = $donnees ['login'] ;
     $password = $donnees ['password'];
     $id = $donnees ['id'];

     // session 

     $_SESSION['login'] = $login;
     $_SESSION['login'] = $id;
    }

if($trouve == 0){
    echo 'Utilisateur introuve';
} */

    //requete 2

    

?>



</body>
</hmtl>




<!--
<br>
<form method = "post" action ="accueil.php">
Choisissez un monde ? 

<select name="monde">
            <option value="1">Marvel</option>
            <option value="2">DC</option>
            <option value="3">Star wars</option>
            <option value="4">Harry potter</option>
            <option value="5">Seigneur des anneaux</option>
        </select>
        <br>

        <button type="submit">Envoyer</button>

</form>
--> 
<?php
/*
//requete 2


  $univers = $_POST['monde'];
   
  /*$marvel = $_POST['1'];
   $dc = $_POST['2'];
   $starwars = $_POST['3'];
   $sda = $_POST['5'];
   $harry = $_POST['4'];

*/
/*
$stmt = $connexion->prepare(' SELECT * FROM monde WHERE id = ? AND id_1 = ? ');

        $stmt -> execute ([$_SESSION['id'], $univers]);
        $resultat = $stmt -> fetch();


        if (isset($resultat)){
            echo $resultat ;

        }




*/





/*$stmt = $connexion->prepare('
    SELECT personne.nom, universs.nom
    FROM monde
    JOIN personne ON monde.id = personne.id
    JOIN universs ON monde.id_1 = universs.id
    WHERE monde.id = ? AND monde.id_1 = ?
');

$stmt->execute([$id_personne, $id_univers]);

$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($resultat as $ligne) {
    echo 'Personne : ' . $ligne['nom'] . ' — Univers : ' . $ligne['nom'] . '<br>';
}

$nomunivers  = $resultat['monde.id'];

echo $nomunivers;

*/
?>
