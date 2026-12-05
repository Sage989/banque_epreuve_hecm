<?php
require_once "../includes/gabarit.php";
page_legale_debut("Mentions légales", "Éditeur, hébergeur et contact de la Banque d'épreuves HECM.");
?>
        <h2>Éditeur du site</h2>
        <p><?php echo e(ETABLISSEMENT); ?><br><?php echo e(RESPONSABLE_ADRESSE); ?><br>Contact : <?php echo e(CONTACT_EMAIL); ?><br>Directeur de la publication : <?php echo e(DIRECTEUR_PUBLICATION); ?></p>

        <h2>Hébergeur</h2>
        <p><?php echo e(HEBERGEUR); ?></p>

        <h2>Nom de domaine</h2>
        <p><?php echo e(DOMAINE); ?></p>

        <h2>Propriété intellectuelle</h2>
        <p>Le site, sa conception et son contenu sont la propriété de l'établissement, sauf mention contraire. Les épreuves restent la propriété de l'établissement ou de leurs auteurs. Toute reproduction ou diffusion non autorisée est interdite.</p>

        <h2>Données personnelles</h2>
        <p>Voir la <a href="confidentialite.php">politique de confidentialité</a> et la <a href="cookies.php">politique des cookies</a>.</p>
<?php page_legale_fin(); ?>
