<?php if (valider("connecte","SESSION"))
{
	echo "<a href=\"controleur.php?action=Logout\"> Se Déconnecter </a>";
}
?>
<?php
$message_envoye = false;

// Vérifie si le formulaire a été soumis
/*if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des données
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Paramètres de l'email
    $destinataire = "mathieu.landreau@centrale.centralelille.fr"; 
    $sujet = "Nouveau message depuis le site de l'atelier - " . $nom;
    $entetes = "From: " . $email . "\r\n" .
               "Reply-To: " . $email . "\r\n" .
               "X-Mailer: PHP/" . phpversion();

    // Fonction d'envoi du mail (nécessite un serveur configuré pour l'envoi de mails)
    mail($destinataire, $sujet, $message, $entetes);
    $message_envoye = true;
}*/
?>

<footer>
    <div class="footer-content">
        
        <div class="contact-container">
            <h2>Contactez-nous</h2>
            
            <?php if ($message_envoye): ?>
                <p class="succes">Votre message a bien été envoyé. Nous vous répondrons très vite.</p>
            <?php endif; ?>

            <form action="" method="POST" class="formulaire-contact">
                <label for="nom">Votre nom :</label>
                <input type="text" id="nom" name="nom" required>

                <label for="email">Votre e-mail :</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Votre message :</label>
                <textarea id="message" name="message" rows="4" required></textarea>
                
                <button type="submit">Envoyer</button>
            </form>
        </div>

		<div class="coordonnees-container">
            <h2>Horaires d'ouverture</h2>
            <p><strong>Lundi à Vendredi :</strong> 8h00 - 12h00 / 13h30 - 17h</p>
            <p>Fermé le week-end et jours fériés.</p>
            <p>L'accès libre-service pour les projets associatifs se fait uniquement sur les horaires d'ouverture.</p>
        </div>

        <div class="coordonnees-container">
            <h2>Informations pratiques</h2>
            <p><strong>Responsable d'atelier :</strong> Maxence Simmonnet</p>
            <p><strong>Adresse :</strong> Atelier mécanique, École Centrale de Lille<br>Cité Scientifique<br>59650 Villeneuve-d'Ascq</p>
            <p><strong>Téléphone :</strong> Numéro de téléphone</p>
        </div>

    </div>
</footer>
