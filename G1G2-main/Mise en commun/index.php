
<?php
session_start();
   include_once "libs/maLibUtils.php";
    include("templates/header.php");

	$view = valider("view"); 

	if (!$view) $view = "accueil"; 

	
	switch($view)
	{		

		default : 
			if (file_exists("templates/$view.php"))
				include("templates/$view.php");

	}


?>



<?php 
 include("templates/footer.php");