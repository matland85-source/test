<?php

include_once("libs/modele.php"); // listes
include_once("libs/maLibUtils.php");// tprint
include_once("libs/maLibForms.php");// mkTable, mkLiens, mkSelect ...
?>


<main>
<div class='carre-login'>
    <h1 class='inv'> Création de compte </h2>



<?php
mkForm("controleur.php");
echo "Elève";
mkInput("radio", "type","eleve");
echo "Professeur ou technicien ";
mkInput("radio","type", "prof_tech");
echo "<br/> <br/>Nom : ";
mkInput("text", "Nom");
echo "<br/> Prenom : ";
mkInput("text", "Prenom");
echo "<br/> adresse e-mail : ";
mkInput("text", "email");
echo "<br/>  mot de passe : ";
mkInput("text", "passe");
echo "<br/>";
mkInput("submit", "action", "Créer mon compte");
endForm();


?>
</div>
</main>
