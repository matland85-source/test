<?php 

include_once("libs/maLibSQL.pdo.php");


function listerUtilisateurs($mode = "tout", $type= "tout" ) {
    $SQL = "SELECT Nom, Prenom, email, id, admin, eleve FROM utilisateurs";
    $conditions = [];

    if ($mode == "autorise") {
        $conditions[] = "enAttente = 0";
    } elseif ($mode == "En attente") {
        $conditions[] = "enAttente = 1";
    }

   
    if ($type == "eleve") {
        $conditions[] = "eleve = 1";
    } elseif ($type == "prof_tech") {
        $conditions[] = "eleve = 0";
    }

    if (count($conditions) > 0) {
        $SQL .= " WHERE " . implode(" AND ", $conditions);
    }

    return parcoursRS(SQLSelect($SQL));
}

function listerUtilisateurs2($mode = "tout", $type= "tout" ) {
    $SQL = "SELECT Nom, Prenom, email, id, admin, eleve FROM utilisateurs";

    if ($mode == "autorise") {
        $SQL .= " WHERE enAttente = 0";
    } elseif ($mode == "En attente") {
         $SQL .= " WHERE enAttente = 1";
    }

        if ($type == 1) {
        $SQL .= " AND eleve = 1";
    } elseif ($type == 0) {
         $SQL .= " AND eleve = 0";
    }

    return parcoursRS(SQLSelect($SQL));



}


function isAdmin($idUser)
{
	$SQL = "SELECT admin FROM utilisateurs WHERE id='$idUser'"; 
	return SQLGetChamp($SQL);
	// vérifie si l'utilisateur est un administrateur
}

function autoriserUtilisateur($idUser) {
    $SQL="UPDATE utilisateurs set enAttente=0 WHERE id='$idUser'";
    SQLUpdate($SQL);
}

function refuserUtilisateur($idUser) {
    $SQL="DELETE FROM utilisateurs where id='$idUser'";
    SQLDelete($SQL);

}

function ajouterUtilisateur($Nom, $Prenom, $email, $passe, $type){
    $SQL= "INSERT INTO utilisateurs(Nom, Prenom, email, passe,eleve) VALUES ('$Nom','$Prenom','$email','$passe','$type') ";
    return SQLInsert($SQL);
}


function verifUserBdd($email,$passe){
    $SQL="SELECT id from utilisateurs WHERE email='$email' AND passe='$passe'";
    return SQLGetChamp($SQL); 


}

function rendreAdmin($idUser){
    $SQL="UPDATE utilisateurs SET admin=1 WHERE id='$idUser'";
    SQLUpdate($SQL);
}

function retirerAdmin($idUser){
    $SQL="UPDATE utilisateurs SET admin=0 WHERE id='$idUser'";
    SQLUpdate($SQL);


}

?>

