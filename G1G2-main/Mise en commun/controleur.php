<?php
session_start();

	include_once "libs/maLibUtils.php";
	include_once "libs/maLibSQL.pdo.php";
	include_once "libs/maLibSecurisation.php"; 
	include_once "libs/modele.php"; 

	$qs = "";

	if ($action = valider("action"))
		
	{
		ob_start ();

		echo "Action = '$action' <br />";

        switch($action) 
        {

            case 'Se connecter':
				
                if ($email = valider('email'))
					
                if ($passe = valider('passe'))

                    if (verifUser($email,$passe))
                       { $qs = "?view=accueil";
					   
					    	
					   }
            break;   

			case 'Logout': 
				
				session_destroy();
				$qs = "?view=accueil";

			break;

			
			
			case 'Créer mon compte' :
				
				if ($Nom = valider('Nom'))
					
                if ($Prenom = valider('Prenom'))
					
				if ($email = valider('email'))
					
                if ($passe = valider('passe'))

				if ($type = valider('type'))
					{
							if ($type == "eleve") 
								{$type=1;}
							if ($type == "prof_tech") 
								{$type=0;}
						
					ajouterUtilisateur($Nom,$Prenom, $email, $passe,$type);
					$msg="Votre demande de création de compte a bien été enregistrée, le responsable de l'atelier doit maintenant la valider.";
					}
				$qs = "?view=accueil"; 



			break;

			case 'Autoriser' :
				
				if ($idUser = valider('idUser'))
					{ autoriserUtilisateur($idUser);

					}
				$qs = "?view=admin"; 
			break;

			case 'Refuser' :
			case 'Retirer accès':
				if ($idUser = valider('idUser'))
					{ refuserUtilisateur($idUser);

					}
				$qs = "?view=admin"; 
			break;

			case 'Rendre administrateur' :
				
				if ($idUser = valider('idUser'))
					{ rendreAdmin($idUser);

					}
				$qs = "?view=admin"; 
			break;

			case 'Retirer rôle administrateur' :
				
				if ($idUser = valider('idUser'))
					{ retirerAdmin($idUser);

					}
				$qs = "?view=admin"; 
			break;

        }

    }

	else die("pas d'action");
    $urlBase = dirname($_SERVER["PHP_SELF"]) . "/index.php";
	// On redirige vers la page index avec les bons arguments

	header("Location:" . $urlBase . $qs);
	//qs doit contenir le symbole '?'

	// On écrit seulement après cette entête
	ob_end_flush();
	
?>