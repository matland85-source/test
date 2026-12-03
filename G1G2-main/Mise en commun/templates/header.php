

<head>
    <meta charset="utf-8" >
    <title>Accueil</title>
    <link href="style1.css" rel="stylesheet">
</head>






<nav>
    <a href="index.php">
        <img class="logo" src="images/logo_centrale.png" alt="Logo centrale">
    </a>
    <a href=index.php?view=accueil>Accueil </a>
    <!--<a href="index.php?view=atelier">Inventaire</a>-->
    <a href="index.php?view=fonctionnement_machines">Fonctionnement des machines</a>
    <a href="index.php?view=enseignants">Enseignants</a>
    <a href="index.php?view=devis">Devis</a>
	<?php
    echo "<a href=index.php?view=inventaire> Inventaire </a>";
if (!valider("connecte","SESSION"))
	echo "<a href=\"index.php?view=login\"> Se connecter </a>";

if (valider("connecte","SESSION"))
{
	echo "<a href=\"controleur.php?action=Logout\"> Se Déconnecter </a>";
}




if (valider("isAdmin","SESSION"))
{
	echo "<a href=index.php?view=admin> Admin </a>";
}

?>
</nav>

