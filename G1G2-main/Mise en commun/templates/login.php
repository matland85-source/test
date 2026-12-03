<main>

    <div class="carre-login">
    <h1 class="inv"> Connexion </h2>

    <?php 

    include_once("libs/modele.php"); // listes
    include_once("libs/maLibUtils.php");// tprint
    include_once("libs/maLibForms.php");// mkTable, mkLiens, mkSelect ...


    mkForm("controleur.php");

    echo "Adresse e-mail : ";
    mkInput("text", "email");

    echo "<br/>  Mot de passe : ";
    mkInput("text", "passe");
    
    echo "<br/>";
    mkInput("submit", "action", "Se connecter");

    echo '<p class="liens-annexes">';
    echo "Si vous n'avez pas encore créé de compte, cliquez ici : <br/>";
    echo '<a href="index.php?view=signIn">sign in</a>';
    echo '</p>';


    endForm()
    ?>
    </div>
</main> 
