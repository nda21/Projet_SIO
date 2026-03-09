

<header>

      <nav class="menu">
            <div class="logo">Administrateur</div>
            <a href="index.php?deco=1"> <button type=submit class="btn-deconnexion"> DECONNEXION </button> </a>
             <div class="menu-buttons">
                         <button class="btn-menu" onclick="window.location.href='accueil.php'">Accueil</button>
                         <button class="btn-menu" onclick="window.location.href='statistique.php'">Statistiques</button>
            </div>
        </nav>
         
       
       
    </header>

    <body>
        <?php 
        // Je suis déja connecté à la base de données pas besion de refaire une connection
            echo "Bienvenue Administrateur";
            $connexion = mysqli_connect($serveurBDD,$userBDD,$mdpBDD,$nomBDD);
            $sql = "SELECT * FROM utilisateur WHERE adresse IS NULL AND type = 0";
            $resultat = mysqli_query($connexion, $sql); // on exécute la requête dans la variable resultat
            $trouve=0;
        ?>
        <section>
        <br>
        <table>
            <h1 > Tableau des éleves qui n'ont indiquer leur adresse </h1>
            <tr>
                <th>Prenom </th>
                <th>Nom </th>
                <th>Tel</th>
                <th>Email </th>

             </tr>
             <?php while($donnees = mysqli_fetch_assoc($resultat)) // pour chaque ligne dans la requête je stock ça dans un tableau $donnees avec comme colonne le nom des champs de la requête SQL
                 { 
                    $trouve=1;
                    ?>
             <tr>
                <td><?php echo $donnees['prenom']; ?> </td>
                <td><?php echo $donnees['nom']; ?> </td>
                <td><?php echo $donnees['tel']; ?> </td>
                <td><?php echo $donnees['email']; ?> </td>
                <?php
             }
                ?>

</table>
<table> 
    <?php 
    // Deuxième requete pour afficher le Total d'éleve qui n'ont pas mis leur adresse
    $total = "SELECT COUNT(*) AS total FROM utilisateur WHERE adresse IS NULL AND type = 0";
    $totals = mysqli_query($connexion, $total);
    $trouve = 0;
    ?>

    <tr>
        <th> Total d'éleve </th>
        <?php while($donnees = mysqli_fetch_assoc($totals)) // pour chaque ligne dans la requête je stock ça dans un tableau $donnees avec comme colonne le nom des champs de la requête SQL
                 { 
                    $trouve=1;
                    ?>
        <th> <?php echo $donnees['total'];?> </th>
        <?php
                 }
                 ?>
</tr>
</table>


</section>
</body>

