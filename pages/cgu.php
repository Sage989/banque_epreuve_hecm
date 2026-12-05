<?php
require_once "../includes/gabarit.php";
page_legale_debut("Conditions générales d'utilisation", "Règles d'accès et d'utilisation de la Banque d'épreuves HECM, réservée aux étudiants de l'établissement.");
?>
        <h2>1. Objet</h2>
        <p>Le site « <?php echo e(SITE_NOM); ?> » permet aux étudiants de <?php echo e(ETABLISSEMENT); ?> de consulter d'anciennes épreuves pour préparer leurs examens. En créant un compte ou en utilisant le site, vous acceptez les présentes conditions.</p>

        <h2>2. Accès réservé aux étudiants</h2>
        <ul>
            <li>Aucune page du site n'est accessible sans compte, à l'exception de la connexion, de l'inscription et des pages d'information légale.</li>
            <li>L'inscription exige un matricule HECM valide, vérifié dans la liste officielle des étudiants.</li>
            <li>Un matricule ne peut être associé qu'à un seul compte.</li>
            <li>Une inscription dont le matricule n'est pas reconnu peut être mise en attente puis acceptée ou refusée par l'administration.</li>
        </ul>

        <h2>3. Votre compte</h2>
        <ul>
            <li>Vous fournissez des informations exactes, notamment votre vrai matricule.</li>
            <li>Votre compte est personnel : n'en communiquez pas les identifiants et ne les partagez avec personne.</li>
            <li>Vous êtes responsable de l'activité réalisée depuis votre compte. Prévenez l'administration si vous pensez qu'il a été utilisé sans votre accord.</li>
        </ul>

        <h2>4. Utilisation des épreuves</h2>
        <p>Les épreuves sont mises à votre disposition pour votre préparation personnelle. Elles restent la propriété de l'établissement ou de leurs auteurs. Il est interdit de les revendre, de les publier ou de les diffuser publiquement sans autorisation.</p>

        <h2>5. Comportements interdits</h2>
        <ul>
            <li>Se faire passer pour un autre étudiant ou utiliser un matricule qui n'est pas le vôtre.</li>
            <li>Chercher à accéder à des pages, comptes ou données auxquels vous n'avez pas droit.</li>
            <li>Extraire massivement les documents par des moyens automatisés.</li>
            <li>Perturber le fonctionnement du site.</li>
        </ul>

        <h2>6. Suspension et suppression</h2>
        <p>L'administration peut suspendre ou refuser un compte en cas de non-respect de ces conditions ou d'information inexacte. Un compte suspendu ne peut plus se connecter. Vous pouvez demander la suppression de votre compte à tout moment (voir la <a href="confidentialite.php">politique de confidentialité</a>).</p>

        <h2>7. Gratuité</h2>
        <p>Le service est gratuit. Aucun paiement n'est demandé, il n'y a donc ni abonnement ni remboursement.</p>

        <h2>8. Disponibilité et exactitude</h2>
        <p>Le site est fourni en l'état. Nous faisons le nécessaire pour qu'il soit disponible et que les documents soient lisibles, mais nous ne garantissons ni l'absence d'interruption ni l'exhaustivité des épreuves. Les anciennes épreuves sont des outils d'entraînement : elles ne préjugent pas du contenu des examens à venir.</p>

        <h2>9. Données personnelles</h2>
        <p>Le traitement de vos données est décrit dans la <a href="confidentialite.php">politique de confidentialité</a> et la <a href="cookies.php">politique des cookies</a>.</p>

        <h2>10. Modification des conditions</h2>
        <p>Ces conditions peuvent évoluer. La date de mise à jour figure en haut de cette page. Si la modification est importante, votre acceptation pourra vous être redemandée.</p>

        <h2>11. Droit applicable</h2>
        <p>Les présentes conditions sont régies par le droit béninois. En cas de litige, et à défaut de règlement amiable, les juridictions béninoises compétentes seront saisies.</p>

        <h2>12. Contact</h2>
        <p><?php echo e(CONTACT_EMAIL); ?></p>
<?php page_legale_fin(); ?>
