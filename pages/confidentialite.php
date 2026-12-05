<?php
require_once "../includes/gabarit.php";
page_legale_debut("Politique de confidentialité", "Quelles données personnelles la Banque d'épreuves HECM collecte, pourquoi, combien de temps, et comment exercer vos droits.");
?>
        <h2>1. Qui est responsable de vos données</h2>
        <p>Le responsable du traitement est <strong><?php echo e(ETABLISSEMENT); ?></strong>, <?php echo e(RESPONSABLE_ADRESSE); ?>. Contact pour toute question sur vos données : <?php echo e(CONTACT_EMAIL); ?>.</p>
        <p>Cette politique est établie conformément au Livre V (protection des données à caractère personnel) de la loi n° 2017-20 du 20 avril 2018 portant Code du numérique en République du Bénin, modifiée par la loi n° 2020-35 du 6 janvier 2021.</p>

        <h2>2. Les données que nous collectons</h2>
        <p>Nous ne collectons que ce qui est nécessaire pour créer votre compte, vérifier que vous êtes étudiant de l'établissement et vous donner accès aux anciennes épreuves.</p>
        <table>
            <tr><th>Donnée</th><th>Pourquoi</th></tr>
            <tr><td>Matricule HECM</td><td>Vérifier votre identité d'étudiant dans la liste officielle et garantir un seul compte par matricule.</td></tr>
            <tr><td>Nom</td><td>Identifier votre compte, notamment lorsqu'un administrateur doit valider manuellement une inscription.</td></tr>
            <tr><td>Adresse e-mail</td><td>Vous connecter à votre compte et vous contacter à propos de celui-ci.</td></tr>
            <tr><td>Filière</td><td>Adapter l'accès aux épreuves à votre parcours.</td></tr>
            <tr><td>Mot de passe</td><td>Protéger votre compte. Il n'est jamais stocké en clair : seule une empreinte chiffrée est conservée.</td></tr>
            <tr><td>Statut du compte (actif, en attente, suspendu, refusé), résultat de la vérification du matricule, date de création</td><td>Gérer l'accès au site et appliquer les conditions d'utilisation.</td></tr>
            <tr><td>Date et version de votre acceptation des conditions et de cette politique</td><td>Conserver la preuve de votre consentement.</td></tr>
        </table>
        <p>Le site peut aussi enregistrer des informations techniques de connexion : voir la section « Données techniques » ci-dessous et la <a href="cookies.php">politique des cookies</a>.</p>

        <h2>3. Ce que nous ne faisons pas</h2>
        <ul>
            <li>Aucun outil de mesure d'audience, de publicité ou de suivi.</li>
            <li>Aucune vente ni cession de vos données à des tiers.</li>
            <li>Aucune décision automatisée ni profilage vous concernant.</li>
            <li>Aucune donnée sensible demandée (santé, opinions, religion, etc.).</li>
            <li>Aucun service tiers chargé dans votre navigateur (les polices et icônes sont hébergées sur le site).</li>
        </ul>

        <h2>4. Vérification de votre matricule</h2>
        <p>Votre matricule est comparé à la liste officielle des étudiants fournie par l'établissement. S'il y figure, votre compte est activé. Sinon, votre inscription est mise en attente : un administrateur habilité l'examine, puis la valide ou la refuse.</p>

        <h2>5. Base légale</h2>
        <p>Le traitement repose sur votre consentement, exprimé en cochant les cases lors de l'inscription, et sur la nécessité de fournir le service que vous demandez (accès aux épreuves réservé aux étudiants). Vous pouvez retirer votre consentement à tout moment en demandant la suppression de votre compte ; cela n'affecte pas la licéité du traitement effectué avant le retrait.</p>

        <h2>6. Qui a accès à vos données</h2>
        <ul>
            <li>Les administrateurs de l'établissement, uniquement selon leurs permissions (gestion des inscriptions, des comptes ou de la liste officielle).</li>
            <li>Notre hébergeur, qui stocke techniquement les données : <?php echo e(HEBERGEUR); ?>.</li>
        </ul>
        <p>Vos données ne sont pas transmises à d'autres organismes, sauf obligation légale.</p>

        <h2>7. Durée de conservation</h2>
        <p>Vos données sont conservées tant que votre compte existe. Vous pouvez demander sa suppression à tout moment ; elle est effectuée dans un délai de <?php echo e(DELAI_SUPPRESSION); ?> et entraîne l'effacement des données listées à la section 2.</p>

        <h2>8. Vos droits</h2>
        <p>Vous disposez d'un droit d'information, d'accès, de rectification, d'opposition, de suppression de vos données et de portabilité. Pour les exercer, écrivez à <?php echo e(CONTACT_EMAIL); ?> depuis l'adresse e-mail de votre compte. Nous pouvons vous demander de justifier de votre identité.</p>
        <p>Si vous estimez que vos droits ne sont pas respectés, vous pouvez saisir l'Autorité de protection des données personnelles (APDP) du Bénin : <a href="https://www.apdp.bj" rel="noopener">www.apdp.bj</a>.</p>

        <h2>9. Sécurité</h2>
        <ul>
            <li>Mots de passe stockés sous forme d'empreinte chiffrée.</li>
            <li>Accès aux pages d'administration limité par permissions.</li>
            <li>Documents d'épreuves accessibles uniquement aux comptes actifs.</li>
            <li>En cas de violation de données susceptible de vous affecter, nous informerons l'APDP et les personnes concernées dans les conditions prévues par le Code du numérique.</li>
        </ul>

        <h2>10. Données techniques</h2>
        <p>Comme tout serveur web, celui qui héberge ce site peut enregistrer des journaux techniques standard (adresse IP, date et heure, page demandée) à des fins de sécurité et de bon fonctionnement. Ces journaux ne sont pas utilisés pour vous suivre.</p>

        <h2>11. Formalités auprès de l'APDP</h2>
        <p>Ce traitement fait l'objet des formalités préalables auprès de l'APDP : <?php echo e(APDP_REFERENCE); ?>.</p>

        <h2>12. Modifications</h2>
        <p>Si cette politique change de manière significative, la date de mise à jour ci-dessus sera modifiée et, si nécessaire, votre consentement sera de nouveau demandé.</p>
<?php page_legale_fin(); ?>
