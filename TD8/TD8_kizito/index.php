<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire - Bienvenue</title>
  <style>
    /* 🌙 Style global */
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f3f3f3, #e0eaff);
      margin: 0;
      padding: 0;
      color: #333;
    }

    /* 🏷️ Titres */
    .titre {
      text-align: center;
      color: #2b3a67;
      margin-top: 40px;
      font-size: 28px;
    }

    /* 📋 Formulaire */
    .formulaire {
      width: 80%;
      max-width: 800px;
      margin: 30px auto;
      background: white;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    /* 🧾 Blocs de champs */
    .bloc {
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
    }

    /* 🎯 Champs texte et zones */
    .champ,
    .zone {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.2s ease;
    }

    .champ:focus,
    .zone:focus {
      border-color: #4c6ef5;
      outline: none;
      box-shadow: 0 0 5px rgba(76, 110, 245, 0.3);
    }

    .zone {
      min-height: 80px;
      resize: vertical;
    }

    /* 🖼️ Images */
    img {
      display: block;
      width: 250px;
      height: auto;
      margin: 20px auto;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    /* 🧠 Bouton d’envoi */
    .btn {
      display: block;
      background: #4c6ef5;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 10px;
      font-size: 18px;
      cursor: pointer;
      transition: background 0.3s ease;
      margin: 30px auto 10px;
    }

    .btn:hover {
      background: #364fc7;
    }

    /* 📱 Responsive */
    @media (max-width: 600px) {
      .formulaire {
        padding: 20px;
      }
      .titre {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>

  <h1 class="titre">Bienvenue sur ma page</h1>

  <form method="POST" action="connexion.php" class="formulaire">

    <div class="bloc">
      <label>Nom :</label>
      <input name="nom" type="text" class="champ">
    </div>

    <div class="bloc">
      <label>Prénom :</label>
      <input name="prenom" type="text" class="champ">
    </div>

    <div class="bloc">
      <label>Login :</label>
      <input name="login" type="text" class="champ">
    </div>

    <div class="bloc">
      <label>Mot de passe :</label>
      <input name="pwd" type="password" class="champ">
    </div>

    <div class="bloc">
      <label>Profession :</label>
      <textarea name="profession" class="zone"></textarea>
    </div>

    <h1 class="titre">Série de questions</h1>

    <div class="bloc">
      <label>Avez-vous le permis (et précisez votre voiture) :</label>
      <textarea name="permis" class="zone"></textarea>
    </div>

    <div class="bloc">
      <label>Où vous voyez-vous dans 10 ans :</label>
      <textarea name="dix" class="zone"></textarea>
    </div>

    <div class="bloc">
      <label>Quel était votre rêve étant petit :</label>
      <textarea name="petit" class="zone"></textarea>
    </div>

    <div class="bloc">
      <label>Si tu devais dire quelques mots à Macron, tu dirais quoi ? :</label>
      <textarea name="macron" class="zone"></textarea>
    </div>

    <h1 class="titre">Série de questions 2</h1>

    <div class="bloc">
      <label>Tu découvres une vérité difficile sur toi. Choisis-tu la lucidité douloureuse ou l’illusion apaisante ?</label>
      <textarea name="couple" class="zone"></textarea>
    </div>

    <div class="bloc">
      <label>Quelle est l’histoire la plus folle que tu as vécue :</label>
      <textarea name="pleurer" class="zone"></textarea>
    </div>

    <div class="bloc">
      <label>On te propose de revivre un moment de ton passé pour corriger une erreur. Accepterais-tu ?</label>
      <textarea name="trompé" class="zone"></textarea>
    </div>

    <img src="bruce_lee.jpg" alt="bruce_lee">
    <div class="bloc">
      <label>Cette personne est réelle ou non ? (Si oui, donnez son nom)</label>
      <textarea name="manipule" class="zone"></textarea>
    </div>

    <img src="bmw.jpg" alt="bmw">
    <div class="bloc">
      <label>Devine le modèle de la voiture :</label>
      <textarea name="goumin" class="zone"></textarea>
    </div>

    <h1 class="titre">Série de questions 3</h1>

    <img src="matuidi.jpg" alt="Matuidi">
    <div class="bloc">
      <label>Qui est cette personne ?</label>
      <input name="personne1" type="text" class="champ">
    </div>


    <img src="fally.jpg" alt="fally">
    <div class="bloc">
      <label>Quel évenement prépare t-il ?</label>
      <input name="personne2" type="text" class="champ">
    </div>


    <img src="doui.jpg" alt="doui">
    <div class="bloc">
      <label>C'est qui ça mère ?</label>
      <input name="personne3" type="text" class="champ">
    </div>


    <div align ="center"><iframe width="454" height="807" src="https://www.youtube.com/embed/aqJ9jjVFZEs" 
        title="Snowfall: Une question de respect (franklin) #like #abonnetoi" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
    </div>
        </iframe><br>
        <div class="bloc">
        <label>qu'es ce que franklin a dit à leon après la discusion avec manboy  : </label>
      <input name="personne4" type="text" class="champ">
    </div>


    <div align ="center"><iframe width="454" height="807" src="https://www.youtube.com/embed/T_WHJqh5nJQ" title="🔴 Enseignement n°782 🔴" 
        frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></div>
    </iframe><br>
    <div class="bloc">
        <label>Quel est le nom de ceux film  : </label>
      <input name="personne5" type="text" class="champ">
    </div>


    <input type="submit" value="OK" class="btn" name="btn_connexion">

  </form>

</body>
</html>
