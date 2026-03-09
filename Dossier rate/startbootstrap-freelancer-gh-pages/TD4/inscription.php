<html>
      <head> 
			<meta charset="utf-8">
  <title>Inscription</title>
  <link rel="stylesheet" type="text/css" href="2style.css">
</head>
      </head> 
      <body>     
	  
	  
	  <form method="post" action="inscription2.php">

login <br> <input name="login" type ="text" ><br>
mot de passe  <input name="mdp" type="password"><br>
Répeter le mot de passe 
<input name ="mdp" type="password" required><br>
Nom <br>
<input name="nom" type = "text" required><br>
Prénom <br>
<input name ="prenom" type = "text" required><br>


Email
<input name="mail" type="email" required><br>



<label for="dob">Date de naissance </label>
        <input type="date" id="dob" name="date_of_birth" required><br>
Sexe
<input type = "radio" name= "genre" value="Monsieur" checked>homme
<input type = "radio" name ="genre" value ="Madame"> femme <br>

Année du bac <br>
<select name = "menu" type ="bac">
    <option> 2020
        <option>2019
            <option>2018
                <option>2017
</select><br>

<input type = "submit" value ="S'inscrire">
</form>
<script>
function checkpassword(){
	const password = doucument.getElementById("password").value;
	if (password.length <10) {
		alert("Le mot de passe doit contenir au moins 10 caractéres.");
		return false;
	}
	return true;
	</script>
 
       </body> 
</html> 