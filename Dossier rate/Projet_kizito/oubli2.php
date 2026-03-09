<?php
if (isset($_POST['email']))

{

$lemail=$_POST['email'];

echo "le formulaire a été envoyé avec comme email la valeur :".$lemail;


}

else

{

?>

V<html> 
    <head> 
    <title> connection </title> 
</head> 
<body>

<input type="email" name="email" placeholder="Email" required>

<button type="submit">Confirmer</button>



</body> 
</html>

<?php

}

?>

<style>
    input {
        width: 100%;
        padding: 10px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }
    button {
        width: 100%;
        padding: 10px;
        background: blue;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover {
        background: darkblue;
    }
</style>
