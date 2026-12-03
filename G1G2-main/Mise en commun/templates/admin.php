<?php 
include_once("libs/modele.php"); // listes
include_once("libs/maLibUtils.php");// tprint
include_once("libs/maLibForms.php");// mkTable, mkLiens, mkSelect ...

if ($_SESSION["isAdmin"] ==false) { 
    $qs="?view=accueil";
     $urlBase = dirname($_SERVER["PHP_SELF"]) . "/index.php";
	// On redirige vers la page index avec les bons arguments

	header("Location:" . $urlBase . $qs);
	//qs doit contenir le symbole '?'

	// On écrit seulement après cette entête
	ob_end_flush();
	

}

?>


<main>
<h1> Gestion des accès </h1>
<h2> Demandes en attente </h2>
<?php

echo "<h3> Demandes d'accès élèves :";
$utilisateurs=listerUtilisateurs("En attente","eleve");
if ($utilisateurs==[]){echo "  <br/> Aucune demande en attente";}
else {
mkTable($utilisateurs, array("Nom", "Prenom", "email"));


mkForm("controleur.php");
mkSelect("idUser", $utilisateurs, "id", "email");
mkInput("submit", "action", "Autoriser");
mkInput("submit", "action", "Refuser");


endForm();}

echo "<h3> Demandes d'accès techiciens ou professeurs :";
$utilisateurs=listerUtilisateurs("En attente","prof_tech");
if ($utilisateurs==[]){echo " <br/> Aucune demande en attente";}
else {
mkTable($utilisateurs, array("Nom", "Prenom", "email"));


mkForm("controleur.php");
mkSelect("idUser", $utilisateurs, "id", "email");
mkInput("submit", "action", "Autoriser");
mkInput("submit", "action", "Refuser");

endForm();}

?>

<h2> Tous les utilisateurs ayants accès </h2>

<?php
$utilisateurs=listerUtilisateurs("autorise");
mkTable($utilisateurs, array("Nom", "Prenom", "email","admin","eleve"));
mkForm("controleur.php");
mkSelect("idUser", $utilisateurs, "id", "email");
mkInput("submit", "action", "Retirer accès");
mkInput("submit", "action", "Rendre administrateur");
mkInput("submit", "action", "Retirer rôle administrateur");

endForm();
?>
</main>
